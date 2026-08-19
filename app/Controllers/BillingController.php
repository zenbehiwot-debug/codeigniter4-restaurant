<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;

class BillingController extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;
    
    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // Get all completed orders for billing
        $orders = $this->orderModel
            ->where('status', 'completed')
            ->orWhere('status', 'preparing')
            ->orderBy('id', 'DESC')
            ->findAll();
        
        $data = [
            'title' => 'Billing',
            'active' => 'billing', // <--- ADDED
            'orders' => $orders
        ];
        
        return view('billing/index', $data);
    }
    
    public function invoice($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/billing')->with('error', 'Order not found');
        }
        
        $orderItems = $this->orderItemModel->getItemsWithMenu($id);
        
        $data = [
            'title' => 'Invoice',
            'order' => $order,
            'order_items' => $orderItems
        ];
        
        return view('billing/invoice', $data);
    }
    
    public function processPayment()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $orderId = $this->request->getPost('order_id');
        $paymentMethod = $this->request->getPost('payment_method');
        
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            return redirect()->to('/billing')->with('error', 'Order not found');
        }
        
        // Update order status to paid
        $this->orderModel->update($orderId, [
            'payment_status' => 'paid',
            'status' => 'completed'
        ]);
        
        return redirect()->to('/billing')->with('success', 'Payment processed successfully for Order #' . $order->order_number);
    }
}