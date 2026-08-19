<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $DBGroup = 'default';
    
    protected $allowedFields = ['order_id', 'menu_item_id', 'quantity', 'unit_price', 'subtotal', 'notes'];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = false;
    
    public function getItemsWithMenu($orderId)
    {
        return $this->select('order_items.*, menu_items.name as item_name')
                    ->join('menu_items', 'menu_items.id = order_items.menu_item_id')
                    ->where('order_items.order_id', $orderId)
                    ->findAll();
    }
    
    public function getOrderTotal($orderId)
    {
        return $this->select('SUM(subtotal) as total')
                    ->where('order_id', $orderId)
                    ->first();
    }
}