<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $DBGroup = 'default';
    
    protected $allowedFields = [
        'table_id', 'user_id', 'order_number', 'customer_name', 
        'customer_phone', 'status', 'total_amount', 'discount', 
        'tax', 'grand_total', 'payment_method', 'payment_status', 'notes'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'table_id' => 'required|numeric',
        'user_id' => 'required|numeric',
        'order_number' => 'required|is_unique[orders.order_number]',
        'status' => 'required|in_list[pending,preparing,ready,completed,cancelled]',
        'payment_status' => 'required|in_list[unpaid,paid,partially_paid]'
    ];
    
    public function generateOrderNumber()
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $count = $this->where('DATE(created_at)', date('Y-m-d'))->countAllResults() + 1;
        return $prefix . $date . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
    
    public function getOrdersWithDetails()
    {
        return $this->select('orders.*, restaurant_tables.table_number, users.username as cashier_name')
                    ->join('restaurant_tables', 'restaurant_tables.id = orders.table_id', 'left')
                    ->join('users', 'users.id = orders.user_id')
                    ->orderBy('orders.id', 'DESC')
                    ->findAll();
    }
    
    public function getTodayOrders()
    {
        return $this->where('DATE(created_at)', date('Y-m-d'))
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
    
    public function getTodaySales()
    {
        return $this->select('SUM(grand_total) as total_sales, COUNT(id) as total_orders')
                    ->where('DATE(created_at)', date('Y-m-d'))
                    ->where('payment_status', 'paid')
                    ->first();
    }
    
    public function getMonthlySales($year, $month)
    {
        return $this->select('SUM(grand_total) as total_sales, COUNT(id) as total_orders')
                    ->where('EXTRACT(YEAR FROM created_at)', $year)
                    ->where('EXTRACT(MONTH FROM created_at)', $month)
                    ->where('payment_status', 'paid')
                    ->first();
    }
    
    public function getOrdersByStatus($status)
    {
        return $this->where('status', $status)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}