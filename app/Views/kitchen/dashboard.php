<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: sans-serif; }
        .order-card { 
            background: white; 
            border-radius: 12px; 
            padding: 20px; 
            margin-bottom: 15px; 
            border-left: 5px solid #ffc107; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
        }
        .btn-ready { background: #28a745; color: white; border: none; padding: 8px 20px; border-radius: 50px; }
    </style>
</head>
<body>
    <?= view('partials/navbar') ?>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-utensils me-2"></i> Kitchen Display</h3>

            <!-- THIS BUTTON IS NOW GUARANTEED TO WORK -->
            <a href="/orders" class="btn btn-warning btn-lg" onclick="window.location.href='/orders'; return false;">
                <i class="fas fa-list me-2"></i> View All Orders
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if (empty($orders)): ?>
            <div class="alert alert-info text-center p-5">
                <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                <h5>No orders cooking right now</h5>
                <p class="text-muted">Waiting for customers to place orders...</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($orders as $order): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="order-card">
                            <div class="d-flex justify-content-between">
                                <h5>Table #<?= $order->table_id ?></h5>
                                <span class="badge bg-warning text-dark"><?= ucfirst($order->status) ?></span>
                            </div>
                            <p><strong>Order:</strong> <?= $order->order_number ?></p>
                            <p><strong>Customer:</strong> <?= $order->customer_name ?></p>
                            <p class="fw-bold text-end">ETB <?= number_format($order->grand_total ?? 0, 2) ?></p>
                            <div class="text-end">
                                <a href="/kitchen/ready/<?= $order->id ?>" class="btn-ready">
                                    <i class="fas fa-check-circle me-1"></i> Mark Ready
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>