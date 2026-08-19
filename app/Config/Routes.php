<?php

namespace Config;

$routes = Services::routes();

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('AuthController');
$routes->setDefaultMethod('login');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

// ============================================
// PUBLIC ROUTES
// ============================================
$routes->get('/', 'HomeController::index');
$routes->get('about', 'AboutController::index');
$routes->get('login', 'AuthController::login');
$routes->post('authenticate', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// Client Registration
$routes->get('client-signup', 'AuthController::clientSignup');
$routes->post('client-register', 'AuthController::clientRegister');

// ============================================
// CLIENT ROUTES
// ============================================
$routes->group('client', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'ClientController::index');
    $routes->get('order', 'ClientController::order');
    $routes->post('start-order', 'ClientController::startOrder');
    $routes->get('cart', 'ClientController::cart');
    $routes->post('add-to-cart', 'ClientController::addToCart');
    $routes->post('remove-from-cart', 'ClientController::removeFromCart');
    $routes->post('update-cart-quantity', 'ClientController::updateCartQuantity');
    $routes->get('checkout', 'ClientController::checkout');
    $routes->post('place-order', 'ClientController::placeOrder');
    $routes->get('order-success/(:num)', 'ClientController::orderSuccess/$1');
});

// ============================================
// ADMIN ROUTES (Login Required + Admin Role)
// ============================================
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('/', 'AdminController::index');
    $routes->get('dashboard', 'AdminController::dashboard');
});

// ============================================
// PROTECTED ROUTES (Login Required)
// ============================================
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    // Dashboard (redirects based on role)
    $routes->get('dashboard', 'DashboardController::index');
    
    // Profile
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
    
    // Categories (Admin only)
    $routes->group('categories', ['filter' => 'auth:admin'], function($routes) {
        $routes->get('/', 'CategoryController::index');
        $routes->get('create', 'CategoryController::create');
        $routes->post('store', 'CategoryController::store');
        $routes->get('edit/(:num)', 'CategoryController::edit/$1');
        $routes->post('update/(:num)', 'CategoryController::update/$1');
        $routes->get('delete/(:num)', 'CategoryController::delete/$1');
        $routes->get('toggle/(:num)', 'CategoryController::toggle/$1');
    });
    
    // Menu Items (Admin only)
    $routes->group('menu', ['filter' => 'auth:admin'], function($routes) {
        $routes->get('/', 'MenuController::index');
        $routes->get('create', 'MenuController::create');
        $routes->post('store', 'MenuController::store');
        $routes->get('edit/(:num)', 'MenuController::edit/$1');
        $routes->post('update/(:num)', 'MenuController::update/$1');
        $routes->get('delete/(:num)', 'MenuController::delete/$1');
        $routes->get('toggle/(:num)', 'MenuController::toggle/$1');
    });
    
    // Tables (Admin only)
    $routes->group('tables', ['filter' => 'auth:admin'], function($routes) {
        $routes->get('/', 'TableController::index');
        $routes->get('create', 'TableController::create');
        $routes->post('store', 'TableController::store');
        $routes->get('edit/(:num)', 'TableController::edit/$1');
        $routes->post('update/(:num)', 'TableController::update/$1');
        $routes->get('delete/(:num)', 'TableController::delete/$1');
        $routes->post('update-status', 'TableController::updateStatus');
    });
    
    // Orders (Admin and Cashier)
    $routes->group('orders', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'OrderController::index');
        $routes->get('create', 'OrderController::create');
        $routes->post('store', 'OrderController::store');
        $routes->get('edit/(:num)', 'OrderController::edit/$1');
        $routes->get('view/(:num)', 'OrderController::view/$1');
        $routes->post('add-item', 'OrderController::addItem');
        $routes->post('remove-item', 'OrderController::removeItem');
        $routes->post('update-quantity', 'OrderController::updateQuantity');
        
        // ============================================
        // KITCHEN TIMER ROUTES
        // ============================================
        $routes->get('start-cooking/(:num)', 'OrderController::startCooking/$1');
        $routes->get('mark-ready/(:num)', 'OrderController::markReady/$1');
        $routes->get('mark-completed/(:num)', 'OrderController::markCompleted/$1');
        // ============================================
        
        // ============================================
        // NEW ADMIN CANCEL & PENDING ROUTES
        // ============================================
        $routes->get('move-pending/(:num)', 'OrderController::movePending/$1');
        $routes->get('cancel-order/(:num)', 'OrderController::cancelOrder/$1');
        // ============================================
        
        $routes->post('complete', 'OrderController::complete');
        $routes->post('payment', 'OrderController::processPayment');
        $routes->get('invoice/(:num)', 'OrderController::invoice/$1');
    });
    
    // Billing (Admin and Cashier)
    $routes->group('billing', ['filter' => 'auth'], function($routes) {
        $routes->get('/', 'BillingController::index');
        $routes->get('invoice/(:num)', 'BillingController::invoice/$1');
        $routes->post('process-payment', 'BillingController::processPayment');
    });
    
    // Reports (Admin only)
    $routes->group('reports', ['filter' => 'auth:admin'], function($routes) {
        $routes->get('/', 'ReportController::index');
        $routes->get('daily', 'ReportController::daily');
        $routes->get('monthly', 'ReportController::monthly');
    });
    
    // Admin - User Management
    $routes->group('admin/users', ['filter' => 'auth:admin'], function($routes) {
        $routes->get('/', 'AuthController::userManagement');
        $routes->get('create', 'AuthController::userCreate');
        $routes->post('store', 'AuthController::userStore');
        $routes->get('edit/(:num)', 'AuthController::userEdit/$1');
        $routes->post('update/(:num)', 'AuthController::userUpdate/$1');
        $routes->get('delete/(:num)', 'AuthController::userDelete/$1');
        $routes->get('toggle/(:num)', 'AuthController::userToggle/$1');
    });
    
    // ============================================
    // KITCHEN ROUTES
    // ============================================
    $routes->group('kitchen', ['filter' => 'auth:kitchen'], function($routes) {
        $routes->get('/', 'KitchenController::index');
        $routes->get('ready/(:num)', 'KitchenController::markReady/$1');
    });
});

// ============================================
// 404 HANDLER
// ============================================
$routes->get('(:any)', function() {
    return redirect()->to('/login');
});