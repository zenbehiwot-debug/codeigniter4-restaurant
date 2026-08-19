<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\MenuItemModel;
use App\Models\TableModel;
use App\Models\PaymentModel;

class OrderController extends BaseController
{
    protected $orderModel;
    protected $orderItemModel;
    protected $menuItemModel;
    protected $tableModel;
    protected $paymentModel;
    
    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->menuItemModel = new MenuItemModel();
        $this->tableModel = new TableModel();
        $this->paymentModel = new PaymentModel();
        helper(['form', 'url']);
    }
    
    // ============================================
    // ORDER LIST
    // ============================================
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $db = \Config\Database::connect();
        $builder = $db->table('orders');
        $builder->select('orders.*, restaurant_tables.table_number');
        $builder->join('restaurant_tables', 'restaurant_tables.id = orders.table_id', 'left');
        $builder->orderBy('orders.id', 'DESC');
        $orders = $builder->get()->getResult();
        
        $data = [
            'title' => 'Orders',
            'active' => 'orders',
            'orders' => $orders,
            'status' => null,
            'statuses' => ['pending', 'preparing', 'ready', 'completed', 'cancelled']
        ];
        
        return view('orders/index', $data);
    }
    
    // ============================================
    // CREATE ORDER
    // ============================================
    public function create()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // Only Admin and Cashier can create orders
        if (!in_array(session()->get('role'), ['admin', 'cashier'])) {
            return redirect()->to('/orders')->with('error', 'Access denied. Only Admin or Cashier can create orders.');
        }
        
        $data = [
            'title' => 'Create Order',
            'tables' => $this->tableModel->getAvailableTables(),
            'menu_items' => $this->menuItemModel->getAvailableItems(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('orders/create', $data);
    }
    
    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if (!in_array(session()->get('role'), ['admin', 'cashier'])) {
            return redirect()->to('/orders')->with('error', 'Access denied. Only Admin or Cashier can create orders.');
        }
        
        $rules = [
            'table_id' => 'required|numeric',
            'customer_name' => 'permit_empty|max_length[100]',
            'customer_phone' => 'permit_empty|max_length[20]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('errors', $this->validator->getErrors());
        }
        
        $orderData = [
            'table_id' => $this->request->getPost('table_id'),
            'user_id' => session()->get('user_id'),
            'order_number' => $this->orderModel->generateOrderNumber(),
            'customer_name' => $this->request->getPost('customer_name') ?: 'Walk-in Customer',
            'customer_phone' => $this->request->getPost('customer_phone'),
            'status' => 'pending',
            'payment_status' => 'unpaid'
        ];
        
        $orderId = $this->orderModel->insert($orderData);
        
        if ($orderId) {
            $this->tableModel->updateStatus($this->request->getPost('table_id'), 'occupied');
            return redirect()->to('/orders/edit/' . $orderId)
                            ->with('success', 'Order created successfully! Add items to the order.');
        } else {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to create order');
        }
    }
    
    // ============================================
    // EDIT ORDER (Add Items)
    // ============================================
    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // BLOCK WAITERS AND KITCHEN FROM EDITING
        $role = session()->get('role');
        if (!in_array($role, ['admin', 'cashier'])) {
            return redirect()->to('/orders')->with('error', 'Access denied. You cannot edit orders.');
        }
        
        $db = \Config\Database::connect();
        $builder = $db->table('orders');
        $builder->select('orders.*, restaurant_tables.table_number');
        $builder->join('restaurant_tables', 'restaurant_tables.id = orders.table_id', 'left');
        $builder->where('orders.id', $id);
        $order = $builder->get()->getRow();
        
        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order not found');
        }
        
        $orderItems = $this->orderItemModel->getItemsWithMenu($id);
        
        $data = [
            'title' => 'Edit Order #' . $order->order_number,
            'order' => $order,
            'order_items' => $orderItems,
            'menu_items' => $this->menuItemModel->getAvailableItems(),
            'tables' => $this->tableModel->findAll()
        ];
        
        return view('orders/edit', $data);
    }
    
    // ============================================
    // ADD ITEM TO ORDER
    // ============================================
    public function addItem()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Login required']);
        }
        
        $orderId = $this->request->getPost('order_id');
        $menuItemId = $this->request->getPost('menu_item_id');
        $quantity = $this->request->getPost('quantity') ?: 1;
        
        $menuItem = $this->menuItemModel->find($menuItemId);
        if (!$menuItem) {
            return $this->response->setJSON(['success' => false, 'message' => 'Menu item not found']);
        }
        
        $existingItem = $this->orderItemModel->where('order_id', $orderId)
                                             ->where('menu_item_id', $menuItemId)
                                             ->first();
        
        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $quantity;
            $subtotal = $newQuantity * $menuItem->price;
            $this->orderItemModel->update($existingItem->id, [
                'quantity' => $newQuantity,
                'subtotal' => $subtotal
            ]);
        } else {
            $this->orderItemModel->insert([
                'order_id' => $orderId,
                'menu_item_id' => $menuItemId,
                'quantity' => $quantity,
                'unit_price' => $menuItem->price,
                'subtotal' => $quantity * $menuItem->price
            ]);
        }
        
        $this->updateOrderTotal($orderId);
        return $this->response->setJSON(['success' => true, 'message' => 'Item added successfully']);
    }
    
    // ============================================
    // REMOVE ITEM FROM ORDER
    // ============================================
    public function removeItem()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Login required']);
        }
        
        $itemId = $this->request->getPost('item_id');
        $orderId = $this->request->getPost('order_id');
        $this->orderItemModel->delete($itemId);
        $this->updateOrderTotal($orderId);
        return $this->response->setJSON(['success' => true, 'message' => 'Item removed successfully']);
    }
    
    // ============================================
    // UPDATE QUANTITY
    // ============================================
    public function updateQuantity()
    {
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Login required']);
        }
        
        $itemId = $this->request->getPost('item_id');
        $quantity = $this->request->getPost('quantity');
        $orderId = $this->request->getPost('order_id');
        
        $item = $this->orderItemModel->find($itemId);
        if ($item) {
            $subtotal = $quantity * $item->unit_price;
            $this->orderItemModel->update($itemId, [
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ]);
            $this->updateOrderTotal($orderId);
            return $this->response->setJSON(['success' => true, 'message' => 'Quantity updated']);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Item not found']);
    }
    
    // ============================================
    // UPDATE ORDER TOTAL
    // ============================================
    private function updateOrderTotal($orderId)
    {
        $total = $this->orderItemModel->getOrderTotal($orderId);
        $grandTotal = $total->total ?? 0;
        $this->orderModel->update($orderId, [
            'total_amount' => $grandTotal,
            'grand_total' => $grandTotal
        ]);
    }
    
    // ============================================
    // COMPLETE ORDER
    // ============================================
    public function complete()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $orderId = $this->request->getPost('order_id');
        $status = $this->request->getPost('status');
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found');
        }
        
        $this->orderModel->update($orderId, ['status' => $status]);
        if ($status == 'completed') {
            $this->tableModel->updateStatus($order->table_id, 'available');
        }
        return redirect()->to('/orders')->with('success', 'Order status updated!');
    }
    
    // ============================================
    // PROCESS PAYMENT
    // ============================================
    public function processPayment()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $orderId = $this->request->getPost('order_id');
        $paymentMethod = $this->request->getPost('payment_method');
        $amount = $this->request->getPost('amount');
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found');
        }
        
        $paymentData = [
            'order_id' => $orderId,
            'user_id' => session()->get('user_id'),
            'payment_number' => $this->paymentModel->generatePaymentNumber(),
            'amount' => $amount,
            'payment_method' => $paymentMethod,
            'payment_status' => 'completed'
        ];
        $this->paymentModel->insert($paymentData);
        $this->orderModel->update($orderId, [
            'payment_method' => $paymentMethod,
            'payment_status' => 'paid',
            'status' => 'completed'
        ]);
        $this->tableModel->updateStatus($order->table_id, 'available');
        return redirect()->to('/orders/invoice/' . $orderId)
                        ->with('success', 'Payment processed successfully!');
    }
    
    // ============================================
    // INVOICE / RECEIPT
    // ============================================
    public function invoice($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // BLOCK WAITERS AND KITCHEN FROM PRINTING INVOICES
        if (!in_array(session()->get('role'), ['admin', 'cashier'])) {
            return redirect()->to('/orders')->with('error', 'Access denied. You cannot print invoices.');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order not found');
        }
        
        $orderItems = $this->orderItemModel->getItemsWithMenu($id);
        $payment = $this->paymentModel->where('order_id', $id)->first();
        $data = [
            'title' => 'Invoice #' . $order->order_number,
            'order' => $order,
            'order_items' => $orderItems,
            'payment' => $payment,
            'user' => session()->get()
        ];
        return view('orders/invoice', $data);
    }
    
    // ============================================
    // VIEW ORDER
    // ============================================
    public function view($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order not found');
        }
        
        $orderItems = $this->orderItemModel->getItemsWithMenu($id);
        $payment = $this->paymentModel->where('order_id', $id)->first();
        $data = [
            'title' => 'Order #' . $order->order_number,
            'order' => $order,
            'order_items' => $orderItems,
            'payment' => $payment,
            'user' => session()->get()
        ];
        return view('orders/view', $data);
    }

    // ============================================
    // KITCHEN TIMER FUNCTIONS
    // ============================================

    public function startCooking($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order not found');
        }
        
        $this->orderModel->update($id, [
            'status' => 'preparing',
            'started_at' => date('Y-m-d H:i:s')
        ]);
        
        return redirect()->back()->with('success', 'Cooking started! Timer is running.');
    }

    public function markReady($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order not found');
        }
        
        $this->orderModel->update($id, [
            'status' => 'ready',
            'completed_at' => date('Y-m-d H:i:s')
        ]);
        
        return redirect()->back()->with('success', 'Order is ready for pickup!');
    }

    public function markCompleted($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Order not found');
        }
        
        $this->orderModel->update($id, [
            'status' => 'completed'
        ]);
        
        $this->tableModel->updateStatus($order->table_id, 'available');
        
        return redirect()->back()->with('success', 'Order completed! Table is now available.');
    }

    // ============================================
    // NEW ADMIN MANAGEMENT FUNCTIONS
    // ============================================

    public function movePending($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found');
        }
        
        $this->orderModel->update($id, ['status' => 'pending']);
        return redirect()->back()->with('success', 'Order moved back to Pending.');
    }

    public function cancelOrder($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->back()->with('error', 'Order not found');
        }
        
        $this->orderModel->update($id, ['status' => 'cancelled']);
        $this->tableModel->updateStatus($order->table_id, 'available');
        return redirect()->back()->with('success', 'Order has been cancelled. Table is now free.');
    }
}