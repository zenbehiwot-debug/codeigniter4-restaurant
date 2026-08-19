<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\MenuItemModel;
use App\Models\TableModel;
use App\Models\OrderModel;

class AdminController extends BaseController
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
        return redirect()->to('/dashboard');
    }
    
    public function dashboard()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied');
        }
        
        $todaySales = $this->orderModel->getTodaySales();
        $pendingOrders = $this->orderModel->where('status !=', 'completed')->countAllResults();
        
        $data = [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'total_menu_items' => $this->menuItemModel->countAllResults(),
            'total_tables' => $this->tableModel->countAllResults(),
            'today_orders' => $this->orderModel->where('DATE(created_at)', date('Y-m-d'))->countAllResults(),
            'today_sales' => $todaySales->total_sales ?? 0,
            'pending_orders' => $pendingOrders,
            'recent_orders' => $this->orderModel->orderBy('id', 'DESC')->limit(5)->findAll(),
            'available_tables' => $this->tableModel->where('status', 'available')->findAll()
        ];
        
        return view('admin/dashboard', $data);
    }
}