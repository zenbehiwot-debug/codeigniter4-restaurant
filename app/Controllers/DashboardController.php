<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\MenuItemModel;
use App\Models\TableModel;
use App\Models\OrderModel;

class DashboardController extends BaseController
{
    protected $categoryModel;
    protected $menuItemModel;
    protected $tableModel;
    protected $orderModel;
    
    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->menuItemModel = new MenuItemModel();
        $this->tableModel = new TableModel();
        $this->orderModel = new OrderModel();
    }
    
    public function index()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $role = session()->get('role');
        
        // If user is client, redirect to client page
        if ($role == 'client') {
            return redirect()->to('/client');
        }
        
        // If user is admin, redirect to admin dashboard
        if ($role == 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        
        // For cashier and other roles - show regular dashboard
        $todaySales = $this->orderModel->getTodaySales();
        $todayOrders = $this->orderModel->getTodayOrders();
        $pendingOrders = $this->orderModel->where('status !=', 'completed')->countAllResults();
        
        $data = [
            'title' => 'Dashboard - Restaurant Management',
            'active' => 'dashboard',
            'total_categories' => $this->categoryModel->countAllResults(),
            'total_menu_items' => $this->menuItemModel->countAllResults(),
            'total_tables' => $this->tableModel->countAllResults(),
            'available_tables' => $this->tableModel->where('status', 'available')->countAllResults(),
            'today_orders' => $todayOrders,
            'today_sales' => $todaySales->total_sales ?? 0,
            'today_order_count' => $todaySales->total_orders ?? 0,
            'pending_orders' => $pendingOrders,
            'recent_orders' => $this->orderModel->orderBy('id', 'DESC')->limit(5)->findAll(),
            'user' => session()->get(),
            'role' => session()->get('role')
        ];
        
        return view('dashboard/index', $data);
    }
}