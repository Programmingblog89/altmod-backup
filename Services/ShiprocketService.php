<?php
namespace Services;

class ShiprocketService {

    private string $email;
    private string $password;
    private string $baseUrl  = 'https://apiv2.shiprocket.in/v1/external';
    private ?string $token   = null;
    private string $tokenFile;

    // ── Your store pickup location details (fill in config) ─────────────────
    private array $pickupConfig = [];

    public function __construct() {
        $this->email     = SHIPROCKET_EMAIL;
        $this->password  = SHIPROCKET_PASSWORD;
        $this->tokenFile = BASE_PATH . '/storage/shiprocket_token.json';
        $this->pickupConfig = [
            'pickup_location'  => SHIPROCKET_PICKUP_LOCATION,  // Name you set in Shiprocket
            'company_name'     => SHIPROCKET_COMPANY_NAME,
            'pickup_pincode'   => SHIPROCKET_PICKUP_PINCODE,
        ];
    }

    // ═════════════════════════════════════════════════════════════════════════
    // AUTH
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Get a valid token — reuses cached token if still valid (24h)
     */
    public function getToken(): string {
        // Check cached token
        if (file_exists($this->tokenFile)) {
            $cached = json_decode(file_get_contents($this->tokenFile), true);
            if (!empty($cached['token']) && !empty($cached['expires_at'])
                && time() < $cached['expires_at']) {
                return $cached['token'];
            }
        }

        // Fetch new token
        $response = $this->post('/auth/login', [
            'email'    => $this->email,
            'password' => $this->password,
        ], false);

        if (empty($response['token'])) {
            throw new \Exception('Shiprocket auth failed: ' . ($response['message'] ?? 'Unknown error'));
        }

        // Cache for 23 hours (token is valid 24h)
        $dir = dirname($this->tokenFile);
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        file_put_contents($this->tokenFile, json_encode([
            'token'      => $response['token'],
            'expires_at' => time() + (23 * 3600),
        ]));

        return $response['token'];
    }

    // ═════════════════════════════════════════════════════════════════════════
    // COURIER SERVICEABILITY
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Check available couriers for a shipment
     */
    public function getServiceableCouriers(
        string $pickupPincode,
        string $deliveryPincode,
        float  $weight,        // in kg
        bool   $cod = false
    ): array {
        $params = http_build_query([
            'pickup_postcode'   => $pickupPincode,
            'delivery_postcode' => $deliveryPincode,
            'weight'            => $weight,
            'cod'               => $cod ? 1 : 0,
        ]);

        return $this->get('/courier/serviceability/?' . $params);
    }

    /**
     * Get best courier recommendation
     */
    public function getBestCourier(
        string $pickupPincode,
        string $deliveryPincode,
        float  $weight,
        bool   $cod = false
    ): ?array {
        $result = $this->getServiceableCouriers($pickupPincode, $deliveryPincode, $weight, $cod);

        if (empty($result['data']['available_courier_companies'])) {
            return null;
        }

        $couriers = $result['data']['available_courier_companies'];

        // Sort by rate ascending, pick cheapest
        usort($couriers, fn($a, $b) => $a['rate'] <=> $b['rate']);

        return $couriers[0];
    }

    // ═════════════════════════════════════════════════════════════════════════
    // ORDERS
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Create a Shiprocket order from our order data
     */
    public function createOrder(array $order, array $items): array {
        $isCod = ($order['payment_method'] === 'cod');

        $orderItems = [];
        foreach ($items as $item) {
            $orderItems[] = [
                'name'       => $item['product_name'],
                'sku'        => 'SKU-' . $item['product_id'],
                'units'      => (int)$item['quantity'],
                'selling_price' => (float)$item['final_price'],
                'discount'   => (float)($item['discount_amount'] ?? 0),
                'tax'        => 0,
                'hsn'        => '',
            ];
        }

        $payload = [
            // Order details
            'order_id'           => $order['order_number'],
            'order_date'         => date('Y-m-d H:i', strtotime($order['created_at'])),
            'pickup_location'    => $this->pickupConfig['pickup_location'],

            // Customer details
            'billing_customer_name'  => $order['full_name'],
            'billing_last_name'      => '',
            'billing_address'        => $order['address_line1'],
            'billing_address_2'      => $order['address_line2'] ?? '',
            'billing_city'           => $order['city'],
            'billing_pincode'        => $order['pincode'],
            'billing_state'          => $order['state'],
            'billing_country'        => $order['country'] ?? 'India',
            'billing_email'          => $order['email'],
            'billing_phone'          => $order['phone'],
            'billing_isd_code'       => '+91',

            // Shipping same as billing
            'shipping_is_billing'    => true,

            // Order items
            'order_items'            => $orderItems,

            // Payment
            'payment_method'         => $isCod ? 'COD' : 'Prepaid',
            'sub_total'              => (float)$order['subtotal'],
            'length'                 => 20,  // cm — adjust per product
            'breadth'                => 15,
            'height'                 => 5,
            'weight'                 => 0.5, // kg — adjust per product

            // Amounts
            'total_discount'         => (float)($order['discount_amount'] ?? 0),
            'shipping_charges'       => (float)($order['shipping_charge'] ?? 0),
            'giftwrap_charges'       => 0,
            'transaction_charges'    => 0,
        ];

        // COD amount
        if ($isCod) {
            $payload['cod_amount'] = (float)$order['total_amount'];
        }

        return $this->post('/orders/create/adhoc', $payload);
    }

    /**
     * Get order details from Shiprocket by SR order ID
     */
    public function getOrder(int $srOrderId): array {
        return $this->get('/orders/show/' . $srOrderId);
    }

    /**
     * Cancel a Shiprocket order
     */
    public function cancelOrder(array $srOrderIds): array {
        return $this->post('/orders/cancel', ['ids' => $srOrderIds]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    // SHIPMENTS
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Generate AWB (assign courier to shipment)
     */
    public function generateAWB(int $shipmentId, int $courierId): array {
        return $this->post('/courier/assign/awb', [
            'shipment_id' => [$shipmentId],
            'courier_id'  => (string)$courierId,
        ]);
    }

    /**
     * Request pickup from courier
     */
    public function requestPickup(array $shipmentIds): array {
        return $this->post('/courier/generate/pickup', [
            'shipment_id' => $shipmentIds,
        ]);
    }

    /**
     * Generate shipping label (PDF URL)
     */
    public function generateLabel(array $shipmentIds): array {
        return $this->post('/courier/generate/label', [
            'shipment_id' => $shipmentIds,
        ]);
    }

    /**
     * Generate invoice (PDF URL)
     */
    public function generateInvoice(array $orderIds): array {
        return $this->post('/orders/print/invoice', [
            'ids' => $orderIds,
        ]);
    }

    /**
     * Generate manifest
     */
    public function generateManifest(array $shipmentIds): array {
        return $this->post('/manifests/generate', [
            'shipment_id' => $shipmentIds,
        ]);
    }

    /**
     * Print manifest
     */
    public function printManifest(array $orderIds): array {
        return $this->post('/manifests/print', [
            'order_ids' => $orderIds,
        ]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    // TRACKING
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Track shipment by AWB code
     */
    public function trackByAWB(string $awb): array {
        return $this->get('/courier/track/awb/' . $awb);
    }

    /**
     * Track shipment by Shiprocket shipment ID
     */
    public function trackShipment(int $shipmentId): array {
        return $this->get('/courier/track/shipment/' . $shipmentId);
    }

    /**
     * Track multiple orders at once
     */
    public function trackMultiple(array $awbs): array {
        return $this->get('/courier/track?awb=' . implode(',', $awbs));
    }

    // ═════════════════════════════════════════════════════════════════════════
    // RETURNS
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Create a return order
     */
    public function createReturn(array $order, array $items): array {
        $orderItems = [];
        foreach ($items as $item) {
            $orderItems[] = [
                'name'          => $item['product_name'],
                'sku'           => 'SKU-' . $item['product_id'],
                'units'         => (int)$item['quantity'],
                'selling_price' => (float)$item['final_price'],
                'discount'      => 0,
                'tax'           => 0,
                'hsn'           => '',
            ];
        }

        return $this->post('/orders/create/return', [
            'order_id'           => 'RET-' . $order['order_number'],
            'order_date'         => date('Y-m-d H:i'),
            'channel_id'         => '',
            'pickup_customer_name'   => $order['full_name'],
            'pickup_last_name'       => '',
            'pickup_address'         => $order['address_line1'],
            'pickup_address_2'       => $order['address_line2'] ?? '',
            'pickup_city'            => $order['city'],
            'pickup_pincode'         => $order['pincode'],
            'pickup_state'           => $order['state'],
            'pickup_country'         => $order['country'] ?? 'India',
            'pickup_email'           => $order['email'],
            'pickup_phone'           => $order['phone'],
            'pickup_isd_code'        => '+91',
            'shipping_customer_name' => SHIPROCKET_COMPANY_NAME,
            'shipping_address'       => SHIPROCKET_PICKUP_ADDRESS,
            'shipping_city'          => SHIPROCKET_PICKUP_CITY,
            'shipping_pincode'       => SHIPROCKET_PICKUP_PINCODE,
            'shipping_country'       => 'India',
            'shipping_state'         => SHIPROCKET_PICKUP_STATE,
            'shipping_email'         => SHIPROCKET_EMAIL,
            'shipping_isd_code'      => '+91',
            'payment_method'         => 'Prepaid',
            'sub_total'              => (float)$order['total_amount'],
            'length'                 => 20,
            'breadth'                => 15,
            'height'                 => 5,
            'weight'                 => 0.5,
            'order_items'            => $orderItems,
        ]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    // CHANNEL
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Get all channels (store integrations)
     */
    public function getChannels(): array {
        return $this->get('/channels');
    }

    /**
     * Get pickup locations
     */
    public function getPickupLocations(): array {
        return $this->get('/settings/company/pickup');
    }

    // ═════════════════════════════════════════════════════════════════════════
    // WEBHOOK HANDLER
    // ═════════════════════════════════════════════════════════════════════════

    /**
     * Parse and validate incoming webhook payload
     */
    public function parseWebhook(): ?array {
        $raw = file_get_contents('php://input');
        if (empty($raw)) return null;

        $data = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) return null;

        return $data;
    }

    // ═════════════════════════════════════════════════════════════════════════
    // HTTP HELPERS
    // ═════════════════════════════════════════════════════════════════════════

    private function get(string $endpoint): array {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $this->getHeaders(),
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($response, true) ?? [];
        if ($httpCode >= 400) {
            error_log('Shiprocket GET ' . $endpoint . ' failed: ' . $response);
        }
        return $decoded;
    }

    private function post(string $endpoint, array $data, bool $withAuth = true): array {
        $ch = curl_init($this->baseUrl . $endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => $withAuth ? $this->getHeaders() : [
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT        => 30,
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $decoded = json_decode($response, true) ?? [];
        if ($httpCode >= 400) {
            error_log('Shiprocket POST ' . $endpoint . ' failed: ' . $response);
        }
        return $decoded;
    }

    private function getHeaders(): array {
        return [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->getToken(),
        ];
    }
}