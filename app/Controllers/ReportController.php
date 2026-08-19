<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\PaymentModel;

class ReportController extends BaseController
{
    protected $orderModel;
    protected $paymentModel;
    
    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->paymentModel = new PaymentModel();
    }
    
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $todaySales = $this->orderModel->getTodaySales();
        
        // Get current month sales
        $year = date('Y');
        $month = date('m');
        $monthlySales = $this->orderModel->getMonthlySales($year, $month);
        
        $data = [
            'title' => 'Reports',
            'active' => 'reports', // <--- ADDED
            'today_sales' => $todaySales,
            'monthly_sales' => $monthlySales,
            'today_orders' => $this->orderModel->getTodayOrders(),
            'year' => $year,
            'month' => $month
        ];
        
        return view('reports/index', $data);
    }
    
    public function daily()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $date = $this->request->getGet('date') ?: date('Y-m-d');
        $orders = $this->orderModel->where('DATE(created_at)', $date)->findAll();
        
        $data = [
            'title' => 'Daily Report',
            'active' => 'reports', // <--- ADDED
            'date' => $date,
            'orders' => $orders,
            'total_sales' => array_sum(array_column($orders, 'grand_total')),
            'total_orders' => count($orders)
        ];
        
        return view('reports/daily', $data);
    }
    
    public function monthly()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $year = $this->request->getGet('year') ?: date('Y');
        $month = $this->request->getGet('month') ?: date('m');
        
        $orders = $this->orderModel->where('EXTRACT(YEAR FROM created_at)', $year)
                                   ->where('EXTRACT(MONTH FROM created_at)', $month)
                                   ->findAll();
        
        $data = [
            'title' => 'Monthly Report',
            'active' => 'reports', // <--- ADDED
            'year' => $year,
            'month' => $month,
            'orders' => $orders,
            'total_sales' => array_sum(array_column($orders, 'grand_total')),
            'total_orders' => count($orders),
            'months' => ['01' => 'January', '02' => 'February', '03' => 'March', '04' => 'April', 
                        '05' => 'May', '06' => 'June', '07' => 'July', '08' => 'August', 
                        '09' => 'September', '10' => 'October', '11' => 'November', '12' => 'December']
        ];
        
        return view('reports/monthly', $data);
    }
}