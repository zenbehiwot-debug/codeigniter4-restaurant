<?php

namespace App\Controllers;

use App\Models\MenuItemModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\TableModel;
use App\Models\PaymentModel;

class ClientController extends BaseController
{
    protected $menuItemModel;
    protected $orderModel;
    protected $orderItemModel;
    protected $tableModel;
    protected $paymentModel;
    
    protected $helpers = ['form', 'url'];
    
    public function __construct()
    {
        $this->menuItemModel = new MenuItemModel();
        $this->orderModel = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->tableModel = new TableModel();
        $this->paymentModel = new PaymentModel();
    }
    
    // ============================================
    // INDEX - Show order form
    // ============================================
    public function index()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if (session()->get('role') != 'client') {
            return redirect()->to('/dashboard');
        }
        
        // Get available tables
        $availableTables = $this->tableModel->getAvailableTables();
        
        $data = [
            'title' => 'Place Your Order',
            'tables' => $availableTables,
            'validation' => \Config\Services::validation()
        ];
        
        return view('client/index', $data);
    }
    
    // ============================================
    // ORDER - Show menu and cart
    // ============================================
    public function order()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        // Allow both clients and waiters to access the ordering page
        $role = session()->get('role');
        if ($role != 'client' && $role != 'waiter') {
            return redirect()->to('/dashboard');
        }
        
        $orderId = session()->get('client_order_id');
        
        // If no active order, redirect to start order
        if (!$orderId) {
            return redirect()->to('/client')->with('error', 'Please start an order first.');
        }
        
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            session()->remove('client_order_id');
            return redirect()->to('/client')->with('error', 'Order not found. Please start a new order.');
        }
        
        // Get categories with items
        $categories = $this->getCategoriesWithItems();
        $orderItems = $this->orderItemModel->getItemsWithMenu($orderId);
        
        // Fixed: Get menu items directly using DB Builder
        $db = \Config\Database::connect();
        $builder = $db->table('menu_items');
        $builder->select('id, category_id, name, description, price, is_available, image_url');
        $builder->where('is_available', true);
        $menuItems = $builder->get()->getResult();
        
        $data = [
            'title' => 'Place Your Order',
            'order' => $order,
            'categories' => $categories,
            'order_items' => $orderItems,
            'menu_items' => $menuItems
        ];
        
        return view('client/order', $data);
    }
    
    // ============================================
    // START ORDER - Create new order
    // ============================================
    public function startOrder()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if (session()->get('role') != 'client' && session()->get('role') != 'waiter') {
            return redirect()->to('/dashboard');
        }
        
        $rules = [
            'table_id' => 'required|numeric',
            'customer_name' => 'required|max_length[100]',
            'customer_phone' => 'required|max_length[20]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('errors', $this->validator->getErrors());
        }
        
        // Create order
        $orderData = [
            'table_id' => $this->request->getPost('table_id'),
            'user_id' => session()->get('user_id'),
            'order_number' => $this->orderModel->generateOrderNumber(),
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_phone' => $this->request->getPost('customer_phone'),
            'status' => 'pending',
            'payment_status' => 'unpaid'
        ];
        
        $orderId = $this->orderModel->insert($orderData);
        
        if ($orderId) {
            // Update table status
            $this->tableModel->updateStatus($this->request->getPost('table_id'), 'occupied');
            
            // Store order ID in session
            session()->set('client_order_id', $orderId);
            
            return redirect()->to('/client/order')->with('success', 'Order started! Add items to your order.');
        } else {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to start order. Please try again.');
        }
    }
    
    // ============================================
    // CART - View Cart
    // ============================================
    public function cart()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if (session()->get('role') != 'client' && session()->get('role') != 'waiter') {
            return redirect()->to('/dashboard');
        }
        
        $orderId = session()->get('client_order_id');
        
        if (!$orderId) {
            return redirect()->to('/client')->with('error', 'Please start an order first.');
        }
        
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            session()->remove('client_order_id');
            return redirect()->to('/client')->with('error', 'Order not found. Please start a new order.');
        }
        
        $orderItems = $this->orderItemModel->getItemsWithMenu($orderId);
        
        $data = [
            'title' => 'Your Cart',
            'order' => $order,
            'order_items' => $orderItems
        ];
        
        return view('client/cart', $data);
    }
    
    // ============================================
    // ADD TO ORDER (FIXED TPYE ERROR)
    // ============================================
    public function addToCart()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login']);
        }
        
        $orderId = session()->get('client_order_id');
        
        if (!$orderId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please start an order first.']);
        }
        
        $menuItemId = $this->request->getPost('menu_item_id');
        $quantity = $this->request->getPost('quantity') ?: 1;
        
        // Validate quantity
        if ($quantity < 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'Quantity must be at least 1']);
        }
        if ($quantity > 99) {
            return $this->response->setJSON(['success' => false, 'message' => 'Maximum quantity is 99']);
        }
        
        // Check if menu item exists
        $menuItem = $this->menuItemModel->find($menuItemId);
        if (!$menuItem) {
            return $this->response->setJSON(['success' => false, 'message' => 'Item not found']);
        }
        
        // Check if item already in cart
        $existingItem = $this->orderItemModel->where('order_id', $orderId)
                                             ->where('menu_item_id', $menuItemId)
                                             ->first();
        
        try {
            if ($existingItem) {
                // Update existing item
                $newQuantity = $existingItem->quantity + $quantity;
                $subtotal = $newQuantity * $menuItem->price;
                $this->orderItemModel->update($existingItem->id, [
                    'quantity' => $newQuantity,
                    'subtotal' => $subtotal
                ]);
            } else {
                // ============================================
                // FIXED: Use direct DB connection to avoid Model binding bug
                // ============================================
                $db = \Config\Database::connect();
                $db->table('order_items')->insert([
                    'order_id' => $orderId,
                    'menu_item_id' => $menuItemId,
                    'quantity' => $quantity,
                    'unit_price' => $menuItem->price,
                    'subtotal' => $quantity * $menuItem->price
                ]);
                // ============================================
            }
            
            // Update order total
            $this->updateOrderTotal($orderId);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Item added to your order!'
            ]);
            
        } catch (\Exception $e) {
            // THIS WILL REVEAL THE EXACT DATABASE ERROR
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Database Error: ' . $e->getMessage()
            ]);
        }
    }
    
    // ============================================
    // REMOVE FROM CART
    // ============================================
    public function removeFromCart()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login']);
        }
        
        $itemId = $this->request->getPost('item_id');
        $orderId = session()->get('client_order_id');
        
        if (!$orderId) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active order']);
        }
        
        $this->orderItemModel->delete($itemId);
        $this->updateOrderTotal($orderId);
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Item removed from your order'
        ]);
    }
    
    // ============================================
    // UPDATE CART QUANTITY
    // ============================================
    public function updateCartQuantity()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Please login']);
        }
        
        $itemId = $this->request->getPost('item_id');
        $quantity = $this->request->getPost('quantity');
        $orderId = session()->get('client_order_id');
        
        if (!$orderId) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active order']);
        }
        
        $item = $this->orderItemModel->find($itemId);
        if ($item) {
            $subtotal = $quantity * $item->unit_price;
            $this->orderItemModel->update($itemId, [
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ]);
            $this->updateOrderTotal($orderId);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Quantity updated'
            ]);
        }
        
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Item not found'
        ]);
    }
    
    // ============================================
    // CHECKOUT
    // ============================================
    public function checkout()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if (session()->get('role') != 'client' && session()->get('role') != 'waiter') {
            return redirect()->to('/dashboard');
        }
        
        $orderId = session()->get('client_order_id');
        
        if (!$orderId) {
            return redirect()->to('/client')->with('error', 'No active order');
        }
        
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            session()->remove('client_order_id');
            return redirect()->to('/client')->with('error', 'Order not found');
        }
        
        $orderItems = $this->orderItemModel->getItemsWithMenu($orderId);
        
        if (empty($orderItems)) {
            return redirect()->to('/client/order')->with('error', 'Your order is empty! Add some items.');
        }
        
        $data = [
            'title' => 'Checkout',
            'order' => $order,
            'order_items' => $orderItems
        ];
        
        return view('client/checkout', $data);
    }
    
    // ============================================
    // PLACE ORDER
    // ============================================
    public function placeOrder()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if (session()->get('role') != 'client' && session()->get('role') != 'waiter') {
            return redirect()->to('/dashboard');
        }
        
        $orderId = session()->get('client_order_id');
        
        if (!$orderId) {
            return redirect()->to('/client')->with('error', 'No active order');
        }
        
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            session()->remove('client_order_id');
            return redirect()->to('/client')->with('error', 'Order not found');
        }
        
        // Update order
        $this->orderModel->update($orderId, [
            'status' => 'preparing',
            'payment_status' => 'paid',
            'notes' => $this->request->getPost('notes') // Save customer comment
        ]);
        
        // Create payment record
        $this->paymentModel->insert([
            'order_id' => $orderId,
            'user_id' => session()->get('user_id'),
            'payment_number' => $this->paymentModel->generatePaymentNumber(),
            'amount' => $order->grand_total,
            'payment_method' => 'cash',
            'payment_status' => 'completed'
        ]);
        
        // Clear session
        session()->remove('client_order_id');
        
        return redirect()->to('/client/order-success/' . $orderId);
    }
    
    // ============================================
    // ORDER SUCCESS
    // ============================================
    public function orderSuccess($orderId)
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        
        if (session()->get('role') != 'client' && session()->get('role') != 'waiter') {
            return redirect()->to('/dashboard');
        }
        
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            return redirect()->to('/client')->with('error', 'Order not found');
        }
        
        $orderItems = $this->orderItemModel->getItemsWithMenu($orderId);
        $payment = $this->paymentModel->where('order_id', $orderId)->first();
        
        $data = [
            'title' => 'Order Successful!',
            'order' => $order,
            'order_items' => $orderItems,
            'payment' => $payment
        ];
        
        return view('client/order_success', $data);
    }
    
    // ============================================
    // HELPER FUNCTIONS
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
    
    private function getCategoriesWithItems()
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT mc.*, COUNT(mi.id) as item_count 
            FROM menu_categories mc
            LEFT JOIN menu_items mi ON mi.category_id = mc.id AND mi.is_available = true
            WHERE mc.is_active = true
            GROUP BY mc.id
            HAVING COUNT(mi.id) > 0
            ORDER BY mc.name
        ");
        return $query->getResult();
    }
}