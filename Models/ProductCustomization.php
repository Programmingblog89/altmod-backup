<?php
// Models/ProductCustomization.php
namespace Models;

class ProductCustomization extends Model {
    protected $table = 'product_customizations';
    
    public function getByProduct($productId) {
        $sql = "SELECT pc.*, cc.category_name, cc.category_key
                FROM {$this->table} pc
                LEFT JOIN customization_categories cc ON pc.category_id = cc.id
                WHERE pc.product_id = :product_id
                ORDER BY cc.display_order ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function addToProduct($productId, $categoryId, $isRequired = 0) {
        $sql = "INSERT INTO {$this->table} (product_id, category_id, is_required) 
                VALUES (:product_id, :category_id, :is_required)
                ON DUPLICATE KEY UPDATE is_required = :is_required";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->bindParam(':is_required', $isRequired);
        
        return $stmt->execute();
    }
    
    public function removeFromProduct($productId, $categoryId) {
        $sql = "DELETE FROM {$this->table} WHERE product_id = :product_id AND category_id = :category_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId);
        $stmt->bindParam(':category_id', $categoryId);
        
        return $stmt->execute();
    }
    
    /**
     * Get product customizations with options and layer images WITH DIMENSIONS
     */
    public function getProductCustomizations($productId) {
        $sql = "SELECT cc.*, pc.is_required
                FROM customization_categories cc
                INNER JOIN {$this->table} pc ON cc.id = pc.category_id
                WHERE pc.product_id = :product_id AND cc.is_active = 1
                ORDER BY cc.display_order ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':product_id', $productId);
        $stmt->execute();
        
        $categories = $stmt->fetchAll();
        
        // Get options for each category
        foreach ($categories as &$category) {
            // Get assigned options only
            $optionSql = "SELECT co.* 
                          FROM customization_options co
                          INNER JOIN product_customization_options pco 
                              ON co.id = pco.option_id
                          WHERE pco.product_id = :product_id 
                              AND pco.category_id = :category_id 
                              AND co.is_active = 1
                          ORDER BY co.display_order ASC";
            
            $optionStmt = $this->db->prepare($optionSql);
            $optionStmt->execute([
                'product_id' => $productId,
                'category_id' => $category['id']
            ]);
            
            $options = $optionStmt->fetchAll();
            
            // Get layer images WITH DIMENSIONS for each option
            foreach ($options as &$option) {
                $layerSql = "SELECT layer_image, image_width, image_height, layer_position, part_position, part_name
                             FROM product_customization_images
                             WHERE product_id = :product_id 
                                 AND category_id = :category_id 
                                 AND option_id = :option_id
                             ORDER BY layer_position ASC, part_position ASC";
                
                $layerStmt = $this->db->prepare($layerSql);
                $layerStmt->execute([
                    'product_id' => $productId,
                    'category_id' => $category['id'],
                    'option_id' => $option['id']
                ]);
                
                $option['layer_images'] = $layerStmt->fetchAll();
            }
            
            $category['options'] = $options;
        }
        
        return $categories;
    }
}