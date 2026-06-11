<?php
// Models/CustomizationOption.php
namespace Models;

class CustomizationOption extends Model {
    protected $table = 'customization_options';
    
    public function getByCategory($categoryId) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE category_id = :category_id AND is_active = 1 
                ORDER BY display_order ASC, option_name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':category_id', $categoryId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getAllWithCategory() {
        $sql = "SELECT o.*, c.category_name, c.category_key
                FROM {$this->table} o
                LEFT JOIN customization_categories c ON o.category_id = c.id
                ORDER BY c.display_order ASC, o.display_order ASC";
        
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
}