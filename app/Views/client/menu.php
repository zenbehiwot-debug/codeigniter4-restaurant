<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Menu' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f8f9fa; }
        .menu-card {
            transition: transform 0.3s ease;
            cursor: pointer;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .menu-card .card-body {
            padding: 20px;
        }
        .menu-card .price {
            font-size: 24px;
            font-weight: 700;
            color: #28a745;
        }
        .btn-order {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 30px;
            padding: 10px 30px;
            font-weight: 600;
            color: white;
        }
        .btn-order:hover {
            transform: scale(1.05);
            color: white;
        }
        .navbar-brand {
            font-weight: 700;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/client/menu">
                <i class="bi bi-shop"></i> Restaurant
            </a>
            <div class="navbar-nav ms-auto">
                <a href="/client/cart" class="btn btn-outline-light position-relative">
                    <i class="bi bi-cart"></i> Cart
                    <?php 
                    $orderId = session()->get('client_order_id');
                    if ($orderId): 
                        $orderItemModel = new \App\Models\OrderItemModel();
                        $itemCount = $orderItemModel->where('order_id', $orderId)->countAllResults();
                    ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= $itemCount ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h2><i class="bi bi-egg-fried"></i> Our Menu</h2>
                <p class="text-muted">Browse our delicious menu items and place your order.</p>
                <hr>
            </div>
        </div>

        <!-- Categories -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="btn-group flex-wrap" role="group">
                    <button class="btn btn-outline-primary active" onclick="filterItems('all')">All</button>
                    <?php foreach ($categories as $category): ?>
                        <button class="btn btn-outline-primary" onclick="filterItems('<?= $category->id ?>')">
                            <?= $category->name ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Menu Items -->
        <div class="row" id="menuItems">
            <?php foreach ($menu_items as $item): ?>
            <div class="col-md-3 mb-4 menu-item" data-category="<?= $item->category_id ?>">
                <div class="card menu-card">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-egg-fried" style="font-size: 48px; color: #667eea;"></i>
                        </div>
                        <h5 class="card-title"><?= $item->name ?></h5>
                        <p class="card-text text-muted small"><?= $item->description ?? '' ?></p>
                        <p class="price">$<?= number_format($item->price, 2) ?></p>
                        <button class="btn btn-sm btn-primary" onclick="addToCart(<?= $item->id ?>)">
                            <i class="bi bi-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Start Order Button -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="/client/order" class="btn btn-order btn-lg">
                    <i class="bi bi-cart"></i> Start Your Order
                </a>
            </div>
        </div>
    </div>

    <script>
        function filterItems(categoryId) {
            const items = document.querySelectorAll('.menu-item');
            const buttons = document.querySelectorAll('.btn-group .btn');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            
            items.forEach(item => {
                if (categoryId === 'all' || item.dataset.category == categoryId) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Highlight active button
            buttons.forEach(btn => {
                if (btn.textContent.includes(categoryId === 'all' ? 'All' : '')) {
                    btn.classList.add('active');
                }
            });
        }
        
        function addToCart(itemId) {
            const orderId = <?= session()->get('client_order_id') ? 'true' : 'false' ?>;
            
            if (!orderId) {
                window.location.href = '/client/order';
                return;
            }
            
            fetch('/client/add-to-cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: 'menu_item_id=' + itemId + '&quantity=1'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Item added to cart!');
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>