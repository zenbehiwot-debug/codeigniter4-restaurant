<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Place Your Order' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* ---------------- ANIMATED BACKGROUND ---------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: linear-gradient(-45deg, #1a1a2e, #16213e, #0f3460, #16213e);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ---------------- NAVBAR ---------------- */
        .navbar-custom {
            background: rgba(26, 26, 46, 0.85);
            backdrop-filter: blur(12px);
            padding: 15px 0;
            box-shadow: 0 4px 30px rgba(0,0,0,0.3);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 26px;
            color: white;
            letter-spacing: 1px;
        }
        .navbar-custom .navbar-brand i { color: #4facfe; margin-right: 8px; }
        .navbar-custom .navbar-brand span { color: #4facfe; }
        
        .btn-cart {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            transition: all 0.3s ease;
            position: relative;
            text-decoration: none;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }
        .btn-cart:hover { 
            background: rgba(255,255,255,0.18); 
            color: white; 
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(79, 172, 254, 0.2);
        }
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ff6b6b;
            color: white;
            border-radius: 50%;
            padding: 2px 9px;
            font-size: 11px;
            font-weight: 700;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .btn-logout {
            background: rgba(255,107,107,0.12);
            border: 1px solid rgba(255,107,107,0.2);
            color: #ff6b6b;
            border-radius: 50px;
            padding: 8px 20px;
            transition: all 0.3s ease;
            text-decoration: none;
            font-weight: 500;
        }
        .btn-logout:hover { 
            background: rgba(255,107,107,0.25); 
            color: #ff6b6b; 
            transform: translateY(-2px);
        }

        /* ---------------- ORDER CONTAINER ---------------- */
        .order-container { max-width: 1400px; margin: 0 auto; padding: 30px 20px; }
        
        /* ---------------- ORDER INFO BAR ---------------- */
        .order-info-bar {
            background: rgba(255, 255, 255, 0.07);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border: 1px solid rgba(255,255,255,0.08);
        }
        .order-info-bar .info-item { display: flex; align-items: center; gap: 12px; }
        .order-info-bar .info-item i { 
            color: #4facfe; 
            font-size: 20px;
            width: 35px;
            height: 35px;
            background: rgba(79, 172, 254, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .order-info-bar .info-item strong { color: #ffffff; font-weight: 600; }
        .order-info-bar .info-item span { color: rgba(255,255,255,0.7); font-weight: 500; }

        /* ---------------- CATEGORY HEADER ---------------- */
        .category-section { margin-bottom: 40px; }
        .category-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 25px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.8) 100%);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            margin-bottom: 25px;
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            border: 1px solid rgba(255,255,255,0.05);
        }
        .category-header h5 { 
            margin: 0; 
            font-weight: 700; 
            font-size: 20px;
            display: flex; 
            align-items: center; 
            gap: 12px; 
        }
        .category-header h5 i { font-size: 24px; }
        .category-header .count-badge {
            background: rgba(255,255,255,0.15);
            padding: 6px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: blur(5px);
        }

        /* ---------------- MENU GRID ---------------- */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        /* ---------------- MENU ITEM CARDS ---------------- */
        .menu-item-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255,255,255,0.06);
            position: relative;
            overflow: hidden;
        }
        .menu-item-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #4facfe, #00f2fe);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .menu-item-card:hover::before { opacity: 1; }
        .menu-item-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            border-color: rgba(79, 172, 254, 0.4);
            background: rgba(255, 255, 255, 0.1);
        }

        .item-image-wrapper {
            text-align: center; 
            margin-bottom: 12px; 
            height: 150px; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            overflow: hidden;
            border-radius: 12px;
        }
        .item-image-wrapper img {
            max-width: 100%; 
            max-height: 150px; 
            border-radius: 12px; 
            object-fit: cover; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .menu-item-card .item-name { 
            font-weight: 700; 
            font-size: 18px; 
            color: #ffffff; 
            margin-bottom: 6px;
            line-height: 1.3;
        }
        .menu-item-card .item-desc { 
            font-size: 13px; 
            color: rgba(255,255,255,0.6); 
            margin-bottom: 14px; 
            min-height: 38px;
            line-height: 1.5;
            font-weight: 300;
        }
        .menu-item-card .item-price { 
            font-size: 22px; 
            font-weight: 700; 
            color: #28a745; 
            margin-bottom: 15px;
            background: rgba(40, 167, 69, 0.15);
            padding: 4px 15px;
            border-radius: 50px;
            display: inline-block;
        }
        
        .btn-add-order {
            background: linear-gradient(135deg, rgba(79, 172, 254, 0.9) 0%, rgba(0, 242, 254, 0.9) 100%);
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 12px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.2);
        }
        .btn-add-order:hover { 
            transform: translateY(-2px) scale(1.02); 
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.4); 
            color: white; 
        }

        /* ---------------- ORDER SIDEBAR ---------------- */
        .order-sidebar {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            position: sticky;
            top: 20px;
            border: 1px solid rgba(255,255,255,0.06);
        }
        .order-sidebar .sidebar-title { 
            font-weight: 700; 
            font-size: 20px; 
            color: #ffffff; 
            margin-bottom: 20px; 
            display: flex; 
            align-items: center; 
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .order-sidebar .sidebar-title i { color: #4facfe; }
        
        .order-detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 14px;
        }
        .order-detail-row:last-child { border-bottom: none; }
        .order-detail-row strong { color: #ffffff; }
        .order-detail-row span { color: rgba(255,255,255,0.6); }
        
        .cart-item-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            font-size: 14px;
        }
        .cart-item-row .item-name { 
            font-weight: 600; 
            color: #ffffff;
        }
        .cart-item-row .item-qty { 
            color: rgba(255,255,255,0.6); 
            font-size: 13px;
            background: rgba(255,255,255,0.05);
            padding: 2px 12px;
            border-radius: 50px;
            display: inline-block;
            margin-top: 3px;
        }
        .cart-item-row .item-price { 
            font-weight: 700; 
            color: #28a745;
            font-size: 16px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 18px 0;
            font-size: 20px;
            font-weight: 700;
            border-top: 2px solid rgba(255,255,255,0.1);
            margin-top: 10px;
            color: #ffffff;
        }
        .total-row .total-amount { 
            color: #28a745; 
            font-size: 24px;
            background: rgba(40, 167, 69, 0.1);
            padding: 4px 18px;
            border-radius: 50px;
        }
        
        .empty-cart { text-align: center; padding: 30px 0; }
        .empty-cart i { font-size: 56px; color: rgba(255,255,255,0.1); margin-bottom: 15px; }
        .empty-cart p { color: rgba(255,255,255,0.5); font-size: 16px; font-weight: 400; }
        .empty-cart small { color: rgba(255,255,255,0.3); }
        
        .payment-methods {
            display: flex;
            gap: 12px;
            margin: 18px 0;
        }
        .payment-method {
            flex: 1;
            padding: 14px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 14px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.03);
        }
        .payment-method:hover { 
            border-color: #4facfe;
            transform: translateY(-2px);
        }
        .payment-method.selected { 
            border-color: #28a745; 
            background: rgba(40, 167, 69, 0.1);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.1);
        }
        .payment-method i { 
            font-size: 28px; 
            display: block; 
            margin-bottom: 6px;
        }
        .payment-method small { font-size: 12px; color: rgba(255,255,255,0.5); font-weight: 500; }
        .payment-method.selected small { color: #28a745; font-weight: 600; }
        .payment-method.selected i { color: #28a745; }
        
        .btn-view-cart {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 100%);
            border: none;
            border-radius: 50px;
            padding: 12px;
            color: white;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            display: block;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }
        .btn-view-cart:hover { 
            transform: translateY(-2px); 
            color: white; 
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, rgba(40, 167, 69, 0.9) 0%, rgba(32, 201, 151, 0.9) 100%);
            border: none;
            border-radius: 50px;
            padding: 14px;
            color: white;
            font-weight: 700;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 17px;
            margin-top: 12px;
            display: block;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.2);
        }
        .btn-checkout:hover { 
            transform: translateY(-2px); 
            color: white; 
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        }
        
        .alert { 
            border-radius: 16px; 
            padding: 15px 20px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            color: white;
        }
        .alert-success { border-left: 4px solid #28a745; }
        .alert-danger { border-left: 4px solid #dc3545; }
        .alert i { margin-right: 10px; }
        
        @media (max-width: 768px) {
            .menu-grid { grid-template-columns: 1fr; }
            .order-info-bar { 
                flex-direction: column; 
                align-items: flex-start; 
                padding: 20px;
            }
            .order-sidebar { 
                position: relative; 
                top: 0; 
                margin-top: 20px; 
            }
        }
        
        @media (max-width: 576px) {
            .menu-item-card { padding: 18px; }
            .order-info-bar .info-item { font-size: 13px; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/client/order">
                <i class="fas fa-utensils"></i> <span>Restaurant</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="/client/cart" class="btn-cart">
                    <i class="fas fa-shopping-cart"></i> Cart
                    <?php if (!empty($order_items)): ?>
                        <span class="cart-badge"><?= count($order_items) ?></span>
                    <?php endif; ?>
                </a>
                <a href="/logout" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="order-container">
        <div class="row">
            <!-- Left Column - Menu -->
            <div class="col-lg-8">
                
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <!-- Order Info -->
                <div class="order-info-bar">
                    <div class="info-item">
                        <i class="fas fa-receipt"></i>
                        <div>
                            <strong>Order #</strong>
                            <br><span><?= $order->order_number ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-chair"></i>
                        <div>
                            <strong>Table</strong>
                            <br><span>#<?= $order->table_id ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <strong>Customer</strong>
                            <br><span><?= $order->customer_name ?></span>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Phone</strong>
                            <br><span><?= $order->customer_phone ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Categories -->
                <?php foreach ($categories as $category): ?>
                    <?php
                    $items = array_filter($menu_items, function($item) use ($category) {
                        return $item->category_id == $category->id;
                    });
                    ?>
                    <?php if (!empty($items)): ?>
                        <div class="category-section">
                            <!-- Category Header -->
                            <div class="category-header">
                                <h5>
                                    <?php if ($category->name == 'Appetizers'): ?>
                                        <i class="fas fa-utensils"></i>
                                    <?php elseif ($category->name == 'Main Course'): ?>
                                        <i class="fas fa-utensil-spoon"></i>
                                    <?php elseif ($category->name == 'Desserts'): ?>
                                        <i class="fas fa-ice-cream"></i>
                                    <?php elseif ($category->name == 'Beverages'): ?>
                                        <i class="fas fa-mug-hot"></i>
                                    <?php elseif ($category->name == 'Soups'): ?>
                                        <i class="fas fa-bowl-food"></i>
                                    <?php else: ?>
                                        <i class="fas fa-tag"></i>
                                    <?php endif; ?>
                                    <?= $category->name ?>
                                </h5>
                                <span class="count-badge"><?= count($items) ?> Items</span>
                            </div>
                            
                            <!-- Menu Items Grid -->
                            <div class="menu-grid">
                                <?php foreach ($items as $item): ?>
                                    <div class="menu-item-card">
                                        
                                        <div class="item-image-wrapper">
                                            <?php if (!empty($item->image_url)): ?>
                                                <img src="<?= base_url('images/' . esc($item->image_url)) ?>" 
                                                     alt="<?= esc($item->name) ?>" 
                                                     style="max-width: 100%; max-height: 150px; border-radius: 12px; object-fit: cover; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                                            <?php else: ?>
                                                <!-- Fallback Icon if no image exists -->
                                                <div class="item-icon">
                                                    <?php if ($category->name == 'Appetizers'): ?>
                                                        <i class="fas fa-utensils"></i>
                                                    <?php elseif ($category->name == 'Main Course'): ?>
                                                        <i class="fas fa-utensil-spoon"></i>
                                                    <?php elseif ($category->name == 'Desserts'): ?>
                                                        <i class="fas fa-ice-cream"></i>
                                                    <?php elseif ($category->name == 'Beverages'): ?>
                                                        <i class="fas fa-mug-hot"></i>
                                                    <?php elseif ($category->name == 'Soups'): ?>
                                                        <i class="fas fa-bowl-food"></i>
                                                    <?php else: ?>
                                                        <i class="fas fa-tag"></i>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="item-name"><?= esc($item->name) ?></div>
                                        <div class="item-desc"><?= esc($item->description) ?></div>
                                        <div class="item-price">ETB <?= number_format($item->price, 2) ?></div>
                                        
                                        <!-- Updated Add to Order Button with AJAX -->
                                        <button class="btn-add-order" onclick="addToOrder(<?= $item->id ?>)">
                                            <i class="fas fa-plus-circle"></i> Add to Order
                                        </button>
                                        
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- Right Column - Order Sidebar -->
            <div class="col-lg-4">
                <div class="order-sidebar">
                    <div class="sidebar-title">
                        <i class="fas fa-receipt"></i> Your Order
                    </div>
                    
                    <div class="order-detail-row">
                        <strong>Order #</strong>
                        <span><?= $order->order_number ?></span>
                    </div>
                    <div class="order-detail-row">
                        <strong>Table</strong>
                        <span>#<?= $order->table_id ?></span>
                    </div>
                    <div class="order-detail-row">
                        <strong>Customer</strong>
                        <span><?= $order->customer_name ?></span>
                    </div>
                    
                    <hr style="border-color: rgba(255,255,255,0.05);">
                    
                    <?php if (empty($order_items)): ?>
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Your order is empty</p>
                            <small>Browse the menu and add items</small>
                        </div>
                    <?php else: ?>
                        <?php foreach ($order_items as $item): ?>
                            <div class="cart-item-row">
                                <div>
                                    <div class="item-name"><?= $item->item_name ?></div>
                                    <div class="item-qty">Qty: <?= $item->quantity ?></div>
                                </div>
                                <div class="item-price">ETB <?= number_format($item->subtotal, 2) ?></div>
                            </div>
                        <?php endforeach; ?>
                        <div class="total-row">
                            <span>Total</span>
                            <span class="total-amount">ETB <?= number_format($order->grand_total, 2) ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <hr style="border-color: rgba(255,255,255,0.05);">
                    
                    <div>
                        <small class="text-muted d-block mb-2"><strong>Payment Method</strong></small>
                        <div class="payment-methods">
                            <div class="payment-method selected" onclick="selectPayment('cash')" data-method="cash">
                                <i class="fas fa-money-bill-wave" style="color: #28a745;"></i>
                                <small>Cash</small>
                            </div>
                            <div class="payment-method" onclick="selectPayment('card')" data-method="card">
                                <i class="fas fa-credit-card" style="color: #4facfe;"></i>
                                <small>Card</small>
                            </div>
                            <div class="payment-method" onclick="selectPayment('mobile')" data-method="mobile">
                                <i class="fas fa-mobile-alt" style="color: #764ba2;"></i>
                                <small>Mobile</small>
                            </div>
                        </div>
                    </div>
                    
                    <a href="/client/cart" class="btn-view-cart">
                        <i class="fas fa-shopping-cart"></i> View Cart
                    </a>
                    
                    <a href="/client/checkout" class="btn-checkout">
                        <i class="fas fa-credit-card"></i> Payment & Place Order
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // ============================================
        // AJAX ADD TO ORDER (No page reload)
        // ============================================
        function addToOrder(itemId) {
            // Get the quantity from the input field
            let qtyInput = document.querySelector(`#qty_${itemId}`);
            let quantity = qtyInput ? qtyInput.value : 1;

            // Change button text to loading state
            let btn = event.target.closest('.btn-add-order');
            let originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
            btn.disabled = true;

            $.ajax({
                url: '/client/add-to-cart',
                type: 'POST',
                data: {
                    menu_item_id: itemId,
                    quantity: quantity,
                    '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                },
                success: function(response) {
                    if (response.success) {
                        // Show success message (optional)
                        alert(response.message);
                        // Reload the page to update the cart sidebar
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Error adding item to your order. Please try again.');
                },
                complete: function() {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }
            });
        }

        // ============================================
        // PAYMENT METHOD SELECTION
        // ============================================
        function selectPayment(method) {
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            document.querySelector(`.payment-method[data-method="${method}"]`).classList.add('selected');
        }
    </script>
</body>
</html>