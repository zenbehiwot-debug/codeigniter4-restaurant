<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?= view('partials/navbar') ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h4><i class="bi bi-person"></i> Welcome, <?= session()->get('full_name') ?>!</h4>
                        <p>You are logged in as a <strong>Client</strong></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-egg-fried" style="font-size: 48px; color: #667eea;"></i>
                        <h5 class="mt-3">Browse Menu</h5>
                        <p>View our delicious menu items</p>
                        <a href="/client/menu" class="btn btn-primary">View Menu</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-cart" style="font-size: 48px; color: #28a745;"></i>
                        <h5 class="mt-3">Place Order</h5>
                        <p>Start a new order</p>
                        <a href="/client/order" class="btn btn-success">New Order</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-clock-history" style="font-size: 48px; color: #ffc107;"></i>
                        <h5 class="mt-3">My Orders</h5>
                        <p>View your order history</p>
                        <a href="/orders" class="btn btn-warning">View Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>