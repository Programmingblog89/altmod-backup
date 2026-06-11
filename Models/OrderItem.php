<?php
namespace Models;

class OrderItem extends Model {
    protected $table = 'order_items';

    /**
     * Get all order items for a designer with full order + product details.
     */
    public function getByDesigner($designerId, $status = null) {
        $where  = $status ? "AND oi.item_status = ?" : "";
        $params = $status ? [$designerId, $status] : [$designerId];

        $sql = "SELECT
                    oi.*,
                    o.order_number, o.full_name, o.phone,
                    o.address_line1, o.address_line2,
                    o.city, o.state, o.pincode,
                    o.payment_method, o.order_notes,
                    o.created_at        AS order_placed_at,
                    p.product_name      AS product_name_fallback,
                    pi.image_path       AS product_image
                FROM order_items oi
                JOIN orders o           ON oi.order_id   = o.id
                JOIN products p         ON oi.product_id = p.id
                LEFT JOIN product_images pi
                    ON pi.product_id = p.id AND pi.is_primary = 1
                WHERE oi.designer_id = ?
                {$where}
                ORDER BY oi.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Use order_items.product_name (stored at purchase time) as primary
        foreach ($rows as &$row) {
            if (empty($row['product_name'])) {
                $row['product_name'] = $row['product_name_fallback'];
            }
        }
        return $rows;
    }

    /**
     * Get a single order item by ID with full details.
     */
    public function findById($id) {
        $sql = "SELECT
                    oi.*,
                    o.order_number, o.full_name, o.phone,
                    o.address_line1, o.address_line2,
                    o.city, o.state, o.pincode,
                    o.payment_method, o.order_notes,
                    o.created_at        AS order_placed_at,
                    p.product_name      AS product_name_fallback,
                    pi.image_path       AS product_image
                FROM order_items oi
                JOIN orders o           ON oi.order_id   = o.id
                JOIN products p         ON oi.product_id = p.id
                LEFT JOIN product_images pi
                    ON pi.product_id = p.id AND pi.is_primary = 1
                WHERE oi.id = ?
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($row && empty($row['product_name'])) {
            $row['product_name'] = $row['product_name_fallback'];
        }
        return $row ?: null;
    }

    /**
     * Update item status with optional shipping fields.
     * Only the owning designer can update.
     */
    public function updateStatus($id, $designerId, $newStatus, $extra = []) {
        $setClauses = ['item_status = ?', 'updated_at = NOW()'];
        $params     = [$newStatus];

        $timestampMap = [

            'production_started' => 'production_started_at',
            'quality_check'      => 'quality_checked_at',
            'packed'             => 'packed_at',
            'shipped'            => 'shipped_at',
            'delivered'          => 'delivered_at',
            'cancelled'          => 'cancelled_at',
        ];

        if (isset($timestampMap[$newStatus])) {
            $setClauses[] = "`{$timestampMap[$newStatus]}` = NOW()";
        }

        // Shipping-specific fields
        $allowedExtra = ['tracking_number', 'courier_name', 'expected_delivery'];
        foreach ($allowedExtra as $col) {
            if (array_key_exists($col, $extra) && $extra[$col] !== null) {
                $setClauses[] = "`{$col}` = ?";
                $params[]     = $extra[$col];
            }
        }

        $params[] = $id;
        $params[] = $designerId;

        $sql  = "UPDATE {$this->table}
                 SET " . implode(', ', $setClauses) . "
                 WHERE id = ? AND designer_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Dashboard stats for a designer.
     */
    public function getDesignerStats($designerId) {
        $sql = "SELECT
                    COUNT(*)                                                           AS total_orders,
                    SUM(CASE WHEN item_status IN ('pending','confirmed') THEN 1 ELSE 0 END) AS new_orders,
                    SUM(CASE WHEN item_status IN ('production_started','quality_check','packed') THEN 1 ELSE 0 END) AS in_production,
                    SUM(CASE WHEN item_status = 'delivered'              THEN 1 ELSE 0 END) AS delivered,
                    COALESCE(SUM(designer_payout), 0)                                  AS total_earned,
                    COALESCE(SUM(CASE WHEN payout_status = 'pending' THEN designer_payout ELSE 0 END), 0) AS pending_payout
                FROM {$this->table}
                WHERE designer_id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$designerId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get all items for a specific order — used by admin order detail page.
     */
    public function getOrderItems($orderId) {
        $sql = "SELECT
                    oi.*,
                    p.product_slug,
                    pi.image_path       AS product_image,
                    d.first_name        AS designer_first_name,
                    d.last_name         AS designer_last_name
                FROM order_items oi
                JOIN products p             ON oi.product_id  = p.id
                LEFT JOIN product_images pi ON pi.product_id  = p.id AND pi.is_primary = 1
                LEFT JOIN designers d       ON oi.designer_id = d.id
                WHERE oi.order_id = ?
                ORDER BY oi.id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['designer_name'] = trim(($row['designer_first_name'] ?? '') . ' ' . ($row['designer_last_name'] ?? ''));
        }
        return $rows;
    }

    /**
     * Alias — some controllers call getByOrder() instead.
     */
    public function getByOrder($orderId) {
        return $this->getOrderItems($orderId);
    }

}