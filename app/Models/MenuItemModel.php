<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuItemModel extends Model
{
    protected $table = 'menu_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $DBGroup = 'default';
    
    protected $allowedFields = [
        'category_id', 
        'name', 
        'description', 
        'price', 
        'image_url', 
        'is_available'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'category_id' => 'required|numeric',
        'name' => 'required|min_length[2]|max_length[100]',
        'price' => 'required|numeric|greater_than[0]',
        'description' => 'permit_empty|max_length[500]'
    ];
    
    // ============================================
    // Get all menu items with their category names
    // (Used by the new Menu Items Dashboard page)
    // ============================================
    public function getMenuItemsWithCategory()
    {
        return $this->select('menu_items.*, menu_categories.name as category_name')
                    ->join('menu_categories', 'menu_categories.id = menu_items.category_id', 'left')
                    ->orderBy('menu_items.id', 'DESC')
                    ->findAll();
    }
    
    // ============================================
    // Get only available items (For Client Order page)
    // ============================================
    public function getAvailableItems()
    {
        return $this->where('is_available', true)->findAll();
    }
    
    // ============================================
    // Get items by category ID
    // ============================================
    public function getItemsByCategory($categoryId)
    {
        return $this->where('category_id', $categoryId)
                    ->where('is_available', true)
                    ->findAll();
    }
    
    // ============================================
    // Toggle availability status
    // ============================================
    public function toggleAvailability($id)
    {
        $item = $this->find($id);
        if ($item) {
            $newStatus = !$item->is_available;
            return $this->update($id, ['is_available' => $newStatus]);
        }
        return false;
    }
}