<?php

namespace App\Controllers;

use App\Models\OrderModel;

class KitchenController extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    // ============================================
    // FORCE REDIRECT: Send Kitchen directly to Orders
    // ============================================
    public function index()
    {
        // Only kitchen staff can access
        if (session()->get('role') != 'kitchen') {
            return redirect()->to('/login');
        }

        // Bypass the dashboard completely - send them straight to orders!
        return redirect()->to('/orders');
    }

    // ============================================
    // MARK ORDER AS READY
    // ============================================
    public function markReady($orderId)
    {
        $this->orderModel->update($orderId, ['status' => 'ready']);
        return redirect()->to('/orders')->with('success', 'Order marked as ready!');
    }
}