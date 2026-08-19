<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Order Details' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?= view('partials/navbar') ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4><i class="bi bi-receipt"></i> Order Details</h4>
                        <div>
                            <span class="badge bg-<?= $order->status == 'completed' ? 'success' : 'primary' ?>">
                                <?= ucfirst($order->status) ?>
                            </span>
                            <span class="badge bg-<?= $order->payment_status == 'paid' ? 'success' : 'danger' ?>">
                                <?= ucfirst($order->payment_status) ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <!-- ============================================ -->
                        <!-- ADDED: Display Customer Comment Here -->
                        <!-- ============================================ -->
                        <?php if (!empty($order->notes)): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-comment me-2"></i>
                            <strong>Customer Note:</strong> <?= esc($order->notes) ?>
                        </div>
                        <?php endif; ?>
                        <!-- ============================================ -->

                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Order #:</strong> <?= $order->order_number ?></p>
                                <p><strong>Table:</strong> #<?= $order->table_number ?? 'N/A' ?></p>
                                <p><strong>Customer:</strong> <?= $order->customer_name ?? 'Walk-in' ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Date:</strong> <?= date('Y-m-d H:i:s', strtotime($order->created_at)) ?></p>
                                <p><strong>Cashier:</strong> <?= session()->get('full_name') ?></p>
                                <p><strong>Status:</strong> <?= ucfirst($order->status) ?></p>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <h5>Order Items</h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td><?= $item->item_name ?></td>
                                    <td>$<?= number_format($item->unit_price, 2) ?></td>
                                    <td><?= $item->quantity ?></td>
                                    <td>$<?= number_format($item->subtotal, 2) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th>$<?= number_format($order->grand_total, 2) ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <?php if ($payment): ?>
                <div class="card">
                    <div class="card-header">
                        <h5><i class="bi bi-credit-card"></i> Payment Details</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Payment #:</strong> <?= $payment->payment_number ?></p>
                        <p><strong>Amount:</strong> $<?= number_format($payment->amount, 2) ?></p>
                        <p><strong>Method:</strong> <?= ucfirst($payment->payment_method) ?></p>
                        <p><strong>Status:</strong> 
                            <span class="badge bg-success"><?= ucfirst($payment->payment_status) ?></span>
                        </p>
                        <p><strong>Date:</strong> <?= date('Y-m-d H:i:s', strtotime($payment->created_at)) ?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="/orders/invoice/<?= $order->id ?>" class="btn btn-primary">
                                <i class="bi bi-printer"></i> Print Invoice
                            </a>
                            <?php if ($order->status != 'completed' && $order->status != 'cancelled'): ?>
                            <a href="/orders/edit/<?= $order->id ?>" class="btn btn-warning">
                                <i class="bi bi-pencil"></i> Edit Order
                            </a>
                            <?php endif; ?>
                            <a href="/orders" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Orders
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>