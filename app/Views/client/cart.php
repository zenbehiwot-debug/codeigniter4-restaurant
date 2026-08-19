<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Your Cart' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ---------------- ANIMATED BACKGROUND ---------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(-45deg, #1a1a2e, #16213e, #0f3460, #16213e);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ---------------- DARK TRANSPARENT NAVBAR ---------------- */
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
        .navbar-custom .btn-outline-light {
            border-color: rgba(255,255,255,0.2);
            color: rgba(255,255,255,0.8);
            border-radius: 50px;
            padding: 8px 25px;
            transition: all 0.3s ease;
        }
        .navbar-custom .btn-outline-light:hover {
            background: rgba(255,255,255,0.1);
            border-color: white;
            color: white;
            transform: translateY(-2px);
        }

        /* ---------------- CART CONTAINER ---------------- */
        .cart-container { 
            max-width: 900px; 
            margin: 0 auto; 
            padding: 40px 20px; 
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ---------------- GLASSMORPHISM CARD ---------------- */
        .cart-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .cart-card h4 {
            color: #ffffff;
            font-weight: 700;
        }
        
        /* ---------------- CART ITEMS ---------------- */
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.8);
        }
        .cart-item:last-child {
            border-bottom: none;
        }
        .cart-item .item-name {
            font-weight: 600;
            color: #ffffff;
        }
        .cart-item .item-price {
            font-weight: 700;
            color: #28a745;
        }
        
        .cart-item .qty-input {
            width: 60px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 5px;
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }
        .cart-item .qty-input:focus {
            outline: none;
            border-color: #4facfe;
            box-shadow: 0 0 10px rgba(79, 172, 254, 0.2);
        }
        
        .btn-remove {
            background: #dc3545;
            border: none;
            border-radius: 8px;
            color: white;
            padding: 5px 12px;
            transition: all 0.3s ease;
        }
        .btn-remove:hover {
            transform: scale(1.1);
            box-shadow: 0 0 15px rgba(220, 53, 69, 0.4);
        }

        /* ---------------- TOTAL SECTION ---------------- */
        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }
        .cart-total .total-amount {
            font-size: 32px;
            font-weight: 700;
            color: #28a745;
        }

        /* ---------------- GLOWING BUTTONS ---------------- */
        .btn-continue {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 12px 30px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-continue:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            color: white;
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 50px;
            padding: 14px 35px;
            color: white;
            font-weight: 700;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 20px rgba(40, 167, 69, 0.2);
        }
        .btn-checkout:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 30px rgba(40, 167, 69, 0.4);
            color: white;
        }

        /* ---------------- RESPONSIVE ---------------- */
        @media (max-width: 576px) {
            .cart-card { padding: 20px; }
            .cart-item { flex-direction: column; align-items: flex-start; gap: 10px; }
            .cart-total { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>
    <!-- Dark Transparent Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/client/order"><i class="fas fa-utensils"></i> Restaurant</a>
            <a href="/client/order" class="btn btn-outline-light"><i class="fas fa-arrow-left"></i> Continue Ordering</a>
        </div>
    </nav>

    <div class="cart-container">
        <div class="cart-card">
            <h4 class="mb-4"><i class="fas fa-shopping-cart me-2"></i> Your Cart</h4>
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" style="background: rgba(40, 167, 69, 0.2); border: 1px solid rgba(40, 167, 69, 0.3); color: white; border-radius: 12px;">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" style="background: rgba(220, 53, 69, 0.2); border: 1px solid rgba(220, 53, 69, 0.3); color: white; border-radius: 12px;">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (empty($order_items)): ?>
                <div class="text-center py-5" style="color: rgba(255,255,255,0.5);">
                    <i class="fas fa-shopping-cart" style="font-size: 60px; opacity: 0.2; margin-bottom: 20px;"></i>
                    <h5>Your cart is empty</h5>
                    <p>Browse the menu and add some delicious items!</p>
                    <a href="/client/order" class="btn btn-outline-light mt-3 rounded-pill px-4">Browse Menu</a>
                </div>
            <?php else: ?>
                <?php foreach ($order_items as $item): ?>
                <div class="cart-item">
                    <div style="flex: 2;">
                        <div class="item-name"><?= $item->item_name ?></div>
                        <small style="color: rgba(255,255,255,0.5);">$<?= number_format($item->unit_price, 2) ?> each</small>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <input type="number" class="qty-input" value="<?= $item->quantity ?>" min="1">
                        <span class="item-price">$<?= number_format($item->subtotal, 2) ?></span>
                        <button class="btn-remove"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="cart-total">
                    <span style="font-size: 20px;">Total:</span>
                    <span class="total-amount">$<?= number_format($order->grand_total, 2) ?></span>
                </div>
                
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="/client/order" class="btn-continue"><i class="fas fa-arrow-left me-2"></i> Add More</a>
                    <a href="/client/checkout" class="btn-checkout"><i class="fas fa-credit-card me-2"></i> Proceed to Checkout</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>