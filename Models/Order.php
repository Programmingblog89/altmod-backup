<?php
namespace Models;

class Order extends Model {
    protected $table = 'orders';

    /**
     * Create new order with order items.
     * Schema matches provided order_items table:
     *   id, order_id, product_id, size_id, product_name, size_name,
     *   quantity, base_price, discount_amount, final_price, subtotal, created_at
     *
     * orders table must have donation_amount column:
     *   ALTER TABLE orders ADD COLUMN donation_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER shipping_charge;
     */
    public function createOrder(array $orderData, array $orderItems) {
        try {
            $this->db->beginTransaction();

            $orderData['order_number'] = $this->generateOrderNumber();
            $orderData['created_at']   = date('Y-m-d H:i:s');
            $orderData['updated_at']   = date('Y-m-d H:i:s');

            // donation_amount default 0 agar pass na ho
            if (!isset($orderData['donation_amount'])) {
                $orderData['donation_amount'] = 0.00;
            }

            $orderId = $this->create($orderData);
            if (!$orderId) {
                throw new \Exception('Failed to insert into orders table');
            }

            foreach ($orderItems as $item) {
                // item subtotal = final_price * quantity
                $itemSubtotal = round((float)$item['final_price'] * (int)$item['quantity'], 2);

                $sql = "INSERT INTO order_items
                            (order_id, product_id, size_id,
                             product_name, size_name,
                             quantity, base_price, discount_amount,
                             final_price, subtotal,
                             created_at)
                        VALUES
                            (:order_id, :product_id, :size_id,
                             :product_name, :size_name,
                             :quantity, :base_price, :discount_amount,
                             :final_price, :subtotal,
                             :created_at)";

                $stmt = $this->db->prepare($sql);
                $result = $stmt->execute([
                    ':order_id'        => $orderId,
                    ':product_id'      => (int) $item['product_id'],
                    ':size_id'         => !empty($item['size_id']) ? (int)$item['size_id'] : null,
                    ':product_name'    => $item['product_name'],
                    ':size_name'       => $item['size_name'] ?? null,
                    ':quantity'        => (int) $item['quantity'],
                    ':base_price'      => (float) $item['base_price'],
                    ':discount_amount' => (float) ($item['discount_amount'] ?? 0),
                    ':final_price'     => (float) $item['final_price'],
                    ':subtotal'        => $itemSubtotal,
                    ':created_at'      => date('Y-m-d H:i:s'),
                ]);

                if (!$result) {
                    throw new \Exception(
                        "Failed to insert order_item for product_id={$item['product_id']}"
                    );
                }
            }

            $this->db->commit();
            return $orderId;

        } catch (\Exception $e) {
            $this->db->rollBack();
            error_log('Order::createOrder() failed: ' . $e->getMessage());
            return false;
        }
    }

    private function generateOrderNumber(): string {
        return 'ORD' . date('YmdHis') . str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    // ── Admin filtered listing ────────────────────────────────────────────────

    public function getFiltered(array $filters = [], int $limit = 20, int $offset = 0): array {
        [$where, $params] = $this->buildWhereClause($filters);

        $sql = "SELECT o.*,
                       u.name   AS customer_name,
                       u.email  AS customer_email,
                       COUNT(oi.id)      AS total_items,
                       SUM(oi.quantity)  AS total_qty
                FROM {$this->table} o
                LEFT JOIN users       u  ON o.user_id = u.id
                LEFT JOIN order_items oi ON o.id      = oi.order_id
                {$where}
                GROUP BY o.id
                ORDER BY o.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) $stmt->bindValue($key, $val);
        $stmt->bindValue(':limit',  $limit,  \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getFilteredCount(array $filters = []): int {
        [$where, $params] = $this->buildWhereClause($filters);
        $sql  = "SELECT COUNT(*) FROM {$this->table} o {$where}";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) $stmt->bindValue($key, $val);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    private function buildWhereClause(array $filters): array {
        $conditions = [];
        $params     = [];

        if (!empty($filters['status'])) {
            $conditions[]      = 'o.order_status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['payment'])) {
            $conditions[]       = 'o.payment_status = :payment';
            $params[':payment'] = $filters['payment'];
        }
        if (!empty($filters['search'])) {
            $conditions[]      = '(o.order_number LIKE :search OR o.full_name LIKE :search OR o.email LIKE :search OR o.phone LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['date_from'])) {
            $conditions[]         = 'DATE(o.created_at) >= :date_from';
            $params[':date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $conditions[]       = 'DATE(o.created_at) <= :date_to';
            $params[':date_to'] = $filters['date_to'];
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }

    // ── Single order ──────────────────────────────────────────────────────────

    public function getOrderWithItems(int $orderId): ?array {
        $order = $this->find($orderId);
        if (!$order) return null;

        $sql = "SELECT oi.*, p.product_slug, pi.image_path
                FROM order_items oi
                LEFT JOIN products      p  ON oi.product_id = p.id
                LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
                WHERE oi.order_id = ?
                ORDER BY oi.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $order['items'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        return $order;
    }

    public function getByOrderNumber(string $orderNumber): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE order_number = ?");
        $stmt->execute([$orderNumber]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getUserOrders(int $userId, ?int $limit = null, int $offset = 0): array {
        $sql = "SELECT o.*, COUNT(oi.id) AS item_count
                FROM {$this->table} o
                LEFT JOIN order_items oi ON o.id = oi.order_id
                WHERE o.user_id = ?
                GROUP BY o.id
                ORDER BY o.created_at DESC";

        if ($limit) {
            $sql .= " LIMIT ? OFFSET ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId, $limit, $offset]);
        } else {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId]);
        }
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getOrderDetails(int $orderId): ?array {
        $sql = "SELECT o.*,
                       u.name  AS customer_name,
                       u.email AS customer_email,
                       u.phone AS customer_mobile
                FROM {$this->table} o
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($order) {
            $sql = "SELECT oi.*, p.product_slug, pi.image_path
                    FROM order_items oi
                    LEFT JOIN products       p  ON oi.product_id = p.id
                    LEFT JOIN product_images pi ON (p.id = pi.product_id AND pi.is_primary = 1)
                    WHERE oi.order_id = ?
                    ORDER BY oi.id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$orderId]);
            $order['items'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        return $order ?: null;
    }

    // ── Status updates ────────────────────────────────────────────────────────

    public function updateStatus(int $orderId, string $status, ?string $notes = null): bool {
        $data = ['order_status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($notes)                   $data['admin_notes']  = $notes;
        if ($status === 'confirmed')  $data['confirmed_at'] = date('Y-m-d H:i:s');
        if ($status === 'shipped')    $data['shipped_at']   = date('Y-m-d H:i:s');
        if ($status === 'delivered')  $data['delivered_at'] = date('Y-m-d H:i:s');
        if ($status === 'cancelled')  $data['cancelled_at'] = date('Y-m-d H:i:s');
        return $this->update($orderId, $data);
    }

    public function updateOrderStatus(int $orderId, string $status): bool {
        return $this->updateStatus($orderId, $status);
    }

    public function updatePaymentStatus(int $orderId, string $status, ?string $transactionId = null): bool {
        $data = ['payment_status' => $status, 'updated_at' => date('Y-m-d H:i:s')];
        if ($transactionId)     $data['transaction_id'] = $transactionId;
        if ($status === 'paid') $data['paid_at']        = date('Y-m-d H:i:s');
        return $this->update($orderId, $data);
    }

    // ── Stats & counts ────────────────────────────────────────────────────────

    public function getOrderStats(?int $userId = null): array {
        $where = $userId ? "WHERE user_id = ?" : "";
        $sql   = "SELECT
                      COUNT(*)  AS total_orders,
                      SUM(CASE WHEN order_status='pending'    THEN 1 ELSE 0 END) AS pending_orders,
                      SUM(CASE WHEN order_status='confirmed'  THEN 1 ELSE 0 END) AS confirmed_orders,
                      SUM(CASE WHEN order_status='processing' THEN 1 ELSE 0 END) AS processing_orders,
                      SUM(CASE WHEN order_status='shipped'    THEN 1 ELSE 0 END) AS shipped_orders,
                      SUM(CASE WHEN order_status='delivered'  THEN 1 ELSE 0 END) AS delivered_orders,
                      SUM(CASE WHEN order_status='cancelled'  THEN 1 ELSE 0 END) AS cancelled_orders,
                      SUM(CASE WHEN order_status='returned'   THEN 1 ELSE 0 END) AS returned_orders,
                      SUM(total_amount)   AS total_revenue,
                      AVG(total_amount)   AS average_order_value
                  FROM {$this->table} {$where}";
        $stmt  = $this->db->prepare($sql);
        $userId ? $stmt->execute([$userId]) : $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    public function count(): int {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }

    public function countByStatus(string $status): int {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE order_status = ?");
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    public function getTotalRevenue(): float {
        return (float) $this->db->query(
            "SELECT COALESCE(SUM(total_amount),0) FROM {$this->table} WHERE payment_status='paid'"
        )->fetchColumn();
    }

    public function getTodayOrders(): int {
        return (int) $this->db->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE DATE(created_at)=CURDATE()"
        )->fetchColumn();
    }

    public function getTodayRevenue(): float {
        return (float) $this->db->query(
            "SELECT COALESCE(SUM(total_amount),0) FROM {$this->table} WHERE DATE(created_at)=CURDATE() AND payment_status='paid'"
        )->fetchColumn();
    }

    public function getMonthlySales(): array {
        $sql = "SELECT DATE_FORMAT(created_at,'%Y-%m') AS month,
                       COUNT(*)          AS total_orders,
                       SUM(total_amount) AS revenue
                FROM {$this->table}
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(created_at,'%Y-%m')
                ORDER BY month ASC";
        return $this->db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getRecent(int $limit = 10): array {
        $sql  = "SELECT o.*, u.name AS customer_name, COUNT(oi.id) AS total_items
                 FROM {$this->table} o
                 LEFT JOIN users       u  ON o.user_id = u.id
                 LEFT JOIN order_items oi ON o.id      = oi.order_id
                 GROUP BY o.id
                 ORDER BY o.created_at DESC
                 LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getRecentOrders(int $limit = 10): array {
        return $this->getRecent($limit);
    }

    public function cancelOrder(int $orderId, ?string $reason = null): bool {
        return $this->update($orderId, [
            'order_status'        => 'cancelled',
            'cancelled_at'        => date('Y-m-d H:i:s'),
            'cancellation_reason' => $reason,
            'updated_at'          => date('Y-m-d H:i:s'),
        ]);
    }

    public function canCancel(int $orderId, int $userId): bool {
        $order = $this->find($orderId);
        if (!$order || $order['user_id'] != $userId) return false;
        return in_array($order['order_status'], ['pending', 'confirmed']);
    }
}