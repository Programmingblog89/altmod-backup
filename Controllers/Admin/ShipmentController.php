<?php
namespace Controllers\Admin;

use Controllers\Controller;
use Models\Order;
use Models\OrderItem;
use Models\Shipment;
use Services\ShiprocketService;

class ShipmentController extends Controller {
    private Order $orderModel;
    private OrderItem $orderItemModel;
    private Shipment $shipmentModel;
    private ShiprocketService $sr;

    public function __construct() {
        $this->orderModel     = new Order();
        $this->orderItemModel = new OrderItem();
        $this->shipmentModel  = new Shipment();
        $this->sr             = new ShiprocketService();
    }

    // ── LIST ─────────────────────────────────────────────────────────────────

    public function index() {
        $this->checkRole('admin');

        $status  = $_GET['status']  ?? '';
        $search  = $_GET['search']  ?? '';
        $filters = array_filter(['status' => $status, 'search' => $search]);

        $shipments       = $this->shipmentModel->getAllWithDetails($filters);
        $stats           = $this->shipmentModel->getStats();
        $unshippedOrders = $this->shipmentModel->getUnshippedOrders();

        $this->view('admin.shipments.index', [
            'shipments'       => $shipments,
            'stats'           => $stats,
            'unshippedOrders' => $unshippedOrders,
            'status'          => $status,
            'search'          => $search,
        ]);
    }

    // ── CREATE SHIPMENT ───────────────────────────────────────────────────────

    /**
     * Step 1: Check serviceability and show courier options — AJAX POST
     * POST /admin/shipments/check-courier
     */
    public function checkCourier() {
        $this->checkRole('admin');

        $orderId = (int)$this->input('order_id');
        $order   = $this->orderModel->find($orderId);

        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        try {
            $isCod   = ($order['payment_method'] === 'cod');
            $result  = $this->sr->getServiceableCouriers(
                SHIPROCKET_PICKUP_PINCODE,
                $order['pincode'],
                0.5,  // default weight kg — TODO: calculate from product weights
                $isCod
            );

            $couriers = $result['data']['available_courier_companies'] ?? [];

            // Sort by rate
            usort($couriers, fn($a, $b) => ($a['rate'] ?? 0) <=> ($b['rate'] ?? 0));

            $this->jsonResponse([
                'success'  => true,
                'couriers' => array_map(fn($c) => [
                    'id'           => $c['courier_company_id'],
                    'name'         => $c['courier_name'],
                    'rate'         => $c['rate'],
                    'etd'          => $c['etd'] ?? 'N/A',
                    'cod'          => $c['cod'] ?? false,
                    'rating'       => $c['rating'] ?? 0,
                ], $couriers),
            ]);
        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Step 2: Create Shiprocket order + assign AWB — AJAX POST
     * POST /admin/shipments/create
     */
    public function create() {
        $this->checkRole('admin');

        $orderId   = (int)$this->input('order_id');
        $courierId = (int)$this->input('courier_id');

        $order = $this->orderModel->getOrderDetails($orderId);
        if (!$order) {
            $this->jsonResponse(['success' => false, 'message' => 'Order not found']);
        }

        // Check not already shipped
        $existing = $this->shipmentModel->getByOrderId($orderId);
        if ($existing) {
            $this->jsonResponse(['success' => false, 'message' => 'Shipment already exists for this order']);
        }

        $items = $this->orderItemModel->getOrderItems($orderId);

        try {
            // 1. Create order in Shiprocket
            $srOrder = $this->sr->createOrder($order, $items);

            if (empty($srOrder['order_id'])) {
                $this->jsonResponse([
                    'success' => false,
                    'message' => $srOrder['message'] ?? 'Failed to create Shiprocket order',
                ]);
            }

            $srOrderId    = $srOrder['order_id'];
            $srShipmentId = $srOrder['shipment_id'];

            // 2. Assign courier & generate AWB
            $awbResponse = $this->sr->generateAWB($srShipmentId, $courierId);
            $awbCode     = $awbResponse['response']['data']['awb_code'] ?? null;
            $courierName = $awbResponse['response']['data']['courier_name'] ?? '';

            // 3. Save to DB
            $shipmentId = $this->shipmentModel->createShipment([
                'order_id'         => $orderId,
                'sr_order_id'      => $srOrderId,
                'sr_shipment_id'   => $srShipmentId,
                'awb_code'         => $awbCode,
                'courier_id'       => $courierId,
                'courier_name'     => $courierName,
                'shipment_status'  => 'NEW',
                'is_cod'           => ($order['payment_method'] === 'cod') ? 1 : 0,
                'cod_amount'       => ($order['payment_method'] === 'cod') ? $order['total_amount'] : 0,
                'pickup_scheduled' => null,
            ]);

            // 4. Update order status
            $this->orderModel->updateStatus($orderId, 'processing', 'Shipment created. AWB: ' . $awbCode);

            $this->jsonResponse([
                'success'       => true,
                'message'       => 'Shipment created successfully!',
                'awb_code'      => $awbCode,
                'sr_order_id'   => $srOrderId,
                'shipment_id'   => $shipmentId,
            ]);

        } catch (\Exception $e) {
            error_log('ShipmentController::create error: ' . $e->getMessage());
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── PICKUP ────────────────────────────────────────────────────────────────

    /**
     * Step 3: Schedule pickup — AJAX POST
     * POST /admin/shipments/{id}/pickup
     */
    public function requestPickup($id) {
        $this->checkRole('admin');

        $shipment = $this->shipmentModel->find($id);
        if (!$shipment) {
            $this->jsonResponse(['success' => false, 'message' => 'Shipment not found']);
        }

        try {
            $response = $this->sr->requestPickup([$shipment['sr_shipment_id']]);

            $pickupDate = $response['response']['pickup_scheduled_date'] ?? date('Y-m-d');

            $this->shipmentModel->updateTracking($id, [
                'shipment_status'  => 'PICKUP SCHEDULED',
                'pickup_scheduled' => $pickupDate,
            ]);

            // Update order status
            $this->orderModel->updateStatus($shipment['order_id'], 'processing',
                'Pickup scheduled for ' . $pickupDate);

            $this->jsonResponse([
                'success'     => true,
                'message'     => 'Pickup scheduled for ' . $pickupDate,
                'pickup_date' => $pickupDate,
            ]);

        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── LABELS & DOCUMENTS ───────────────────────────────────────────────────

    /**
     * Generate shipping label — AJAX POST
     * POST /admin/shipments/{id}/label
     */
    public function generateLabel($id) {
        $this->checkRole('admin');

        $shipment = $this->shipmentModel->find($id);
        if (!$shipment) {
            $this->jsonResponse(['success' => false, 'message' => 'Shipment not found']);
        }

        try {
            $response  = $this->sr->generateLabel([$shipment['sr_shipment_id']]);
            $labelUrl  = $response['label_url'] ?? null;

            if (!$labelUrl) {
                $this->jsonResponse(['success' => false, 'message' => 'Label not ready yet. Try again in a moment.']);
            }

            $this->shipmentModel->updateTracking($id, ['label_url' => $labelUrl]);

            $this->jsonResponse(['success' => true, 'label_url' => $labelUrl]);

        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Generate invoice — AJAX POST
     * POST /admin/shipments/{id}/invoice
     */
    public function generateInvoice($id) {
        $this->checkRole('admin');

        $shipment = $this->shipmentModel->find($id);
        if (!$shipment) {
            $this->jsonResponse(['success' => false, 'message' => 'Shipment not found']);
        }

        try {
            $response   = $this->sr->generateInvoice([$shipment['sr_order_id']]);
            $invoiceUrl = $response['invoice_url'] ?? null;

            if (!$invoiceUrl) {
                $this->jsonResponse(['success' => false, 'message' => 'Invoice not ready yet.']);
            }

            $this->shipmentModel->updateTracking($id, ['invoice_url' => $invoiceUrl]);

            $this->jsonResponse(['success' => true, 'invoice_url' => $invoiceUrl]);

        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Generate manifest — AJAX POST
     * POST /admin/shipments/{id}/manifest
     */
    public function generateManifest($id) {
        $this->checkRole('admin');

        $shipment = $this->shipmentModel->find($id);
        if (!$shipment) {
            $this->jsonResponse(['success' => false, 'message' => 'Shipment not found']);
        }

        try {
            $this->sr->generateManifest([$shipment['sr_shipment_id']]);
            $response    = $this->sr->printManifest([$shipment['sr_order_id']]);
            $manifestUrl = $response['manifest_url'] ?? null;

            if (!$manifestUrl) {
                $this->jsonResponse(['success' => false, 'message' => 'Manifest not ready yet.']);
            }

            $this->shipmentModel->updateTracking($id, ['manifest_url' => $manifestUrl]);

            $this->jsonResponse(['success' => true, 'manifest_url' => $manifestUrl]);

        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── TRACKING ─────────────────────────────────────────────────────────────

    /**
     * Refresh tracking status — AJAX POST
     * POST /admin/shipments/{id}/track
     */
    public function track($id) {
        $this->checkRole('admin');

        $shipment = $this->shipmentModel->find($id);
        if (!$shipment || empty($shipment['awb_code'])) {
            $this->jsonResponse(['success' => false, 'message' => 'Shipment or AWB not found']);
        }

        try {
            $response   = $this->sr->trackByAWB($shipment['awb_code']);
            $trackData  = $response['tracking_data'] ?? [];
            $srStatus   = $trackData['shipment_track'][0]['current_status'] ?? $shipment['shipment_status'];
            $activities = $trackData['shipment_track_activities'] ?? [];

            // Update our DB
            $updateData = ['shipment_status' => $srStatus];

            // Auto-update order status on delivery
            if (str_contains(strtolower($srStatus), 'delivered')) {
                $this->orderModel->updateStatus($shipment['order_id'], 'delivered',
                    'Delivered — confirmed by Shiprocket');
                $updateData['delivered_at'] = date('Y-m-d H:i:s');
            } elseif (str_contains(strtolower($srStatus), 'in transit') ||
                      str_contains(strtolower($srStatus), 'out for delivery')) {
                $this->orderModel->updateStatus($shipment['order_id'], 'shipped');
            } elseif (str_contains(strtolower($srStatus), 'rto')) {
                $this->orderModel->updateStatus($shipment['order_id'], 'returned');
            }

            $this->shipmentModel->updateTracking($id, $updateData);

            $this->jsonResponse([
                'success'    => true,
                'status'     => $srStatus,
                'activities' => array_slice($activities, 0, 10),
            ]);

        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── CANCEL ───────────────────────────────────────────────────────────────

    /**
     * Cancel shipment — AJAX POST
     * POST /admin/shipments/{id}/cancel
     */
    public function cancel($id) {
        $this->checkRole('admin');

        $shipment = $this->shipmentModel->find($id);
        if (!$shipment) {
            $this->jsonResponse(['success' => false, 'message' => 'Shipment not found']);
        }

        try {
            $this->sr->cancelOrder([$shipment['sr_order_id']]);

            $this->shipmentModel->updateTracking($id, ['shipment_status' => 'CANCELLED']);
            $this->orderModel->updateStatus($shipment['order_id'], 'cancelled', 'Shipment cancelled');

            $this->jsonResponse(['success' => true, 'message' => 'Shipment cancelled']);

        } catch (\Exception $e) {
            $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ── WEBHOOK (public — no auth) ────────────────────────────────────────────

    /**
     * Shiprocket posts status updates here
     * POST /webhook/shiprocket
     */
    public function webhook() {
        $data = $this->sr->parseWebhook();

        if (!$data) {
            http_response_code(400);
            exit('Bad Request');
        }

        error_log('Shiprocket webhook: ' . json_encode($data));

        $awb    = $data['awb']    ?? $data['awb_code']    ?? null;
        $status = $data['status'] ?? $data['current_status'] ?? null;

        if ($awb && $status) {
            $shipment = $this->shipmentModel->getByAWB($awb);
            if ($shipment) {
                $this->shipmentModel->updateTracking($shipment['id'], [
                    'shipment_status' => strtoupper($status),
                ]);

                // Auto-sync order status
                $statusLower = strtolower($status);
                if (str_contains($statusLower, 'delivered')) {
                    $this->orderModel->updateStatus($shipment['order_id'], 'delivered');
                } elseif (str_contains($statusLower, 'out for delivery') || str_contains($statusLower, 'in transit')) {
                    $this->orderModel->updateStatus($shipment['order_id'], 'shipped');
                } elseif (str_contains($statusLower, 'rto')) {
                    $this->orderModel->updateStatus($shipment['order_id'], 'returned');
                } elseif (str_contains($statusLower, 'cancelled')) {
                    $this->orderModel->updateStatus($shipment['order_id'], 'cancelled');
                }
            }
        }

        http_response_code(200);
        echo json_encode(['status' => 'ok']);
        exit;
    }

    // ── PRIVATE ───────────────────────────────────────────────────────────────

    private function jsonResponse(array $data): void {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}