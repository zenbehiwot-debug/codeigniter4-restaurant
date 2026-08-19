<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $DBGroup = 'default';
    
    protected $allowedFields = ['order_id', 'user_id', 'payment_number', 'amount', 'payment_method', 'payment_status', 'transaction_id', 'notes'];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function generatePaymentNumber()
    {
        $prefix = 'PAY';
        $date = date('Ymd');
        $count = $this->where('DATE(created_at)', date('Y-m-d'))->countAllResults() + 1;
        return $prefix . $date . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
    
    public function getPaymentsWithDetails()
    {
        return $this->select('payments.*, orders.order_number, users.username as cashier_name')
                    ->join('orders', 'orders.id = payments.order_id')
                    ->join('users', 'users.id = payments.user_id')
                    ->orderBy('payments.id', 'DESC')
                    ->findAll();
    }
}