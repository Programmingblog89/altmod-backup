<?php
namespace Models;

class Shipment extends Model {
    protected $table = 'shipments';

    /**
     * Create shipment record linked to order
     */
    public function createShipment(array $data): int|false {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->create($data);
    }

    /**
     * Get shipment by order ID
     */
    public function getByOrderId(int $orderId): ?array {
        $sql  = "SELECT s.*, o.order_number, o.full_name, o.phone,
                        o.city, o.state, o.pincode, o.payment_method,
                        o.total_amount, o.order_status
                 FROM {$this->table} s
                 INNER JOIN orders o ON s.order_id = o.id
                 WHERE s.order_id = ?
                 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get shipment by SR shipment ID
     */
    public function getBySRShipmentId(int $srShipmentId): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE sr_shipment_id = ? LIMIT 1");
        $stmt->execute([$srShipmentId]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Get shipment by AWB
     */
    public function getByAWB(string $awb): ?array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE awb_code = ? LIMIT 1");
        $stmt->execute([$awb]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Update shipment status & tracking info
     */
    public function updateTracking(int $id, array $data): bool {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return (bool)$this->update($id, $data);
    }

    /**
     * Get all shipments for admin with order + courier info
     */
    public function getAllWithDetails(array $filters = []): array {
        $conditions = [];
        $params     = [];

        if (!empty($filters['status'])) {
            $conditions[]      = 's.shipment_status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['search'])) {
            $conditions[]      = '(o.order_number LIKE :search OR s.awb_code LIKE :search OR o.full_name LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $sql  = "SELECT s.*,
                        o.order_number, o.full_name, o.phone,
                        o.city, o.state, o.pincode,
                        o.payment_method, o.total_amount,
                        o.order_status, o.email
                 FROM {$this->table} s
                 INNER JOIN orders o ON s.order_id = o.id
                 {$where}
                 ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $val) $stmt->bindValue($key, $val);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get shipment stats for dashboard
     */
    public function getStats(): array {
        $sql  = "SELECT
                     COUNT(*) AS total,
                     SUM(CASE WHEN shipment_status = 'NEW'       THEN 1 ELSE 0 END) AS new_shipments,
                     SUM(CASE WHEN shipment_status = 'PICKUP SCHEDULED' THEN 1 ELSE 0 END) AS pickup_scheduled,
                     SUM(CASE WHEN shipment_status = 'IN TRANSIT' THEN 1 ELSE 0 END) AS in_transit,
                     SUM(CASE WHEN shipment_status = 'DELIVERED'  THEN 1 ELSE 0 END) AS delivered,
                     SUM(CASE WHEN shipment_status = 'CANCELLED'  THEN 1 ELSE 0 END) AS cancelled,
                     SUM(CASE WHEN shipment_status = 'RTO'        THEN 1 ELSE 0 END) AS rto
                 FROM {$this->table}";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];
    }

    /**
     * Orders not yet shipped (for "create shipment" list)
     */
    public function getUnshippedOrders(): array {
        $sql  = "SELECT o.*,
                        COUNT(oi.id) AS item_count
                 FROM orders o
                 LEFT JOIN order_items oi ON o.id = oi.order_id
                 LEFT JOIN shipments s    ON o.id = s.order_id
                 WHERE o.order_status IN ('confirmed','processing')
                   AND s.id IS NULL
                 GROUP BY o.id
                 ORDER BY o.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}