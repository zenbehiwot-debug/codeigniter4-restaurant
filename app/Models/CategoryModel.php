<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'menu_categories';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $DBGroup = 'default';
    
    protected $allowedFields = ['name', 'description', 'is_active'];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[50]|is_unique[menu_categories.name]',
        'description' => 'permit_empty|max_length[255]'
    ];
    
    protected $validationMessages = [
        'name' => [
            'is_unique' => 'This category name already exists.'
        ]
    ];
    
    public function getActiveCategories()
    {
        return $this->where('is_active', true)->findAll();
    }
    
    public function getCategoryWithItems($id)
    {
        return $this->select('menu_categories.*, COUNT(menu_items.id) as item_count')
                    ->join('menu_items', 'menu_items.category_id = menu_categories.id', 'left')
                    ->where('menu_categories.id', $id)
                    ->groupBy('menu_categories.id')
                    ->first();
    }
    
    public function getAllCategoriesWithCount()
    {
        return $this->select('menu_categories.*, COUNT(menu_items.id) as item_count')
                    ->join('menu_items', 'menu_items.category_id = menu_categories.id', 'left')
                    ->groupBy('menu_categories.id')
                    ->findAll();
    }
}