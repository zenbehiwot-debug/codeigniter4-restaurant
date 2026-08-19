<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Checkout' ?></title>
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

        /* ---------------- CHECKOUT CONTAINER ---------------- */
        .checkout-container { 
            max-width: 900px; 
            margin: 0 auto; 
            padding: 40px 20px; 
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ---------------- GLASSMORPHISM CARDS ---------------- */
        .checkout-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 40px 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .checkout-card h4, .checkout-card h6 {
            color: #ffffff;
        }
        .checkout-card hr {
            border-color: rgba(255, 255, 255, 0.08);
        }

        /* ---------------- ORDER SUMMARY SECTION ---------------- */
        .order-summary {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .order-summary span {
            color: rgba(255, 255, 255, 0.8);
        }
        .total-price {
            font-size: 32px;
            font-weight: 700;
            color: #28a745;
        }

        /* ---------------- PAYMENT METHODS ---------------- */
        .payment-method {
            padding: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            background: rgba(255, 255, 255, 0.03);
            color: rgba(255, 255, 255, 0.7);
        }
        .payment-method:hover {
            border-color: #4facfe;
            transform: translateY(-3px);
        }
        .payment-method.selected {
            border-color: #28a745;
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }
        .payment-method i {
            font-size: 32px;
            display: block;
            margin-bottom: 5px;
        }

        /* ---------------- ORDER DETAILS GLASS BOX ---------------- */
        .order-details-box {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .order-details-box p, .order-details-box label {
            color: rgba(255, 255, 255, 0.8);
        }
        .order-details-box strong {
            color: #ffffff;
        }

        /* ---------------- SPECIAL REQUESTS TEXTAREA ---------------- */
        .form-control {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #4facfe;
            box-shadow: 0 0 20px rgba(79, 172, 254, 0.2);
            color: white;
        }

        /* ---------------- GLOWING PAYMENT BUTTON ---------------- */
        .btn-place-order {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 50px;
            padding: 16px;
            color: white;
            font-weight: 700;
            width: 100%;
            font-size: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(40, 167, 69, 0.2);
        }
        .btn-place-order:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 30px rgba(40, 167, 69, 0.4);
            color: white;
        }

        /* ---------------- RESPONSIVE ---------------- */
        @media (max-width: 768px) {
            .checkout-card { padding: 30px 20px; }
            .total-price { font-size: 28px; }
        }
    </style>
</head>
<body>
    <!-- Dark Transparent Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="/client/order"><i class="fas fa-utensils"></i> Restaurant</a>
            <a href="/client/cart" class="btn btn-outline-light"><i class="fas fa-arrow-left"></i> Back to Cart</a>
        </div>
    </nav>

    <div class="checkout-container">
        <div class="checkout-card">
            <h4 class="mb-4"><i class="fas fa-credit-card me-2"></i> Checkout</h4>
            <hr>
            
            <div class="row g-4">
                <div class="col-md-7">
                    <h6>Order Summary</h6>
                    <div class="order-summary">
                        <?php foreach ($order_items as $item): ?>
                        <div class="d-flex justify-content-between py-2">
                            <span><?= $item->item_name ?> x<?= $item->quantity ?></span>
                            <span>$<?= number_format($item->subtotal, 2) ?></span>
                        </div>
                        <?php endforeach; ?>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong style="color: white;">Total:</strong>
                            <span class="total-price">$<?= number_format($order->grand_total, 2) ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6>Payment Method</h6>
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="payment-method selected" data-method="cash" onclick="selectPayment(this)">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <small>Cash</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="payment-method" data-method="card" onclick="selectPayment(this)">
                                    <i class="fas fa-credit-card"></i>
                                    <small>Card</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="payment-method" data-method="mobile" onclick="selectPayment(this)">
                                    <i class="fas fa-mobile-alt"></i>
                                    <small>Mobile</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-5">
                    <div class="order-details-box">
                        <h6>Order Details</h6>
                        <p><strong>Order #:</strong> <?= $order->order_number ?></p>
                        <p><strong>Table:</strong> #<?= $order->table_id ?></p>
                        <p><strong>Customer:</strong> <?= $order->customer_name ?></p>
                        <p><strong>Phone:</strong> <?= $order->customer_phone ?></p>
                        <hr>
                        
                        <form action="/client/place-order" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="payment_method" id="payment_method" value="cash">
                            
                            <!-- Special Requests / Comments -->
                            <div class="mb-3">
                                <label for="notes" class="fw-bold">Special Requests / Comments</label>
                                <textarea name="notes" id="notes" class="form-control" rows="3" 
                                          placeholder="e.g. No onions, extra sauce, allergy notes..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn-place-order">
                                <i class="fas fa-check-circle me-2"></i> Payment & Place Order
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function selectPayment(el) {
            document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
            el.classList.add('selected');
            document.getElementById('payment_method').value = el.dataset.method;
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>