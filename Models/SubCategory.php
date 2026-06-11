<?php
namespace Models;

class SubCategory extends Model {
    protected $table = 'sub_categories';

    /**
     * Get all sub-categories with category name, creator, and product count.
     */
    public function getAll(): array {
        $sql = "SELECT sc.*,
                       c.category_name,
                       u.name        AS added_by_name,
                       COUNT(p.id)   AS product_count
                FROM {$this->table} sc
                LEFT JOIN categories c ON sc.category_id = c.id
                LEFT JOIN users u      ON sc.added_by    = u.id
                LEFT JOIN products p   ON p.subcategory_id = sc.id
                GROUP BY sc.id
                ORDER BY sc.added_date DESC";

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Get sub-categories for a given category (used in dropdowns).
     */
    public function getByCategory($categoryId): array {
        $sql = "SELECT sc.*, c.category_name, u.name AS added_by_name
                FROM {$this->table} sc
                LEFT JOIN categories c ON sc.category_id = c.id
                LEFT JOIN users u      ON sc.added_by    = u.id
                WHERE sc.category_id = ?
                ORDER BY sc.sub_category_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    /**
     * Check whether any products are linked to this sub-category.
     */
    public function hasProducts(int $subCategoryId): bool {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM products WHERE subcategory_id = ? LIMIT 1"
        );
        $stmt->execute([$subCategoryId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Count products linked to this sub-category.
     */
    public function getProductCount(int $subCategoryId): int {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM products WHERE subcategory_id = ?"
        );
        $stmt->execute([$subCategoryId]);
        return (int) $stmt->fetchColumn();
    }
}