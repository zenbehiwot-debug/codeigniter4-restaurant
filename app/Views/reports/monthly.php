<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Monthly Report' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?= view('partials/navbar') ?>
    
    <div class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-calendar-month"></i> Monthly Sales Report</h4>
                <form method="get" class="d-flex">
                    <select name="month" class="form-select me-2">
                        <?php foreach ($months as $m => $name): ?>
                            <option value="<?= $m ?>" <?= $month == $m ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" class="form-control me-2" name="year" value="<?= $year ?>" style="width: 80px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> View
                    </button>
                </form>
            </div>
            <div class="card-body">
                <h5><?= $months[$month] ?> <?= $year ?></h5>
                
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h6>Total Sales</h6>
                                <h3>$<?= number_format($total_sales, 2) ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h6>Total Orders</h6>
                                <h3><?= $total_orders ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <h6>Average Order</h6>
                                <h3>$<?= $total_orders > 0 ? number_format($total_sales / $total_orders, 2) : '0.00' ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h6>Daily Average</h6>
                                <h3>$<?= number_format($total_sales / 30, 2) ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                
                <h5>Order Details</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Table</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?= $order->order_number ?></td>
                                <td>#<?= $order->table_id ?? 'N/A' ?></td>
                                <td><?= $order->customer_name ?? 'Walk-in' ?></td>
                                <td>$<?= number_format($order->grand_total, 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= $order->status == 'completed' ? 'success' : 'primary' ?>">
                                        <?= ucfirst($order->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $order->payment_status == 'paid' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($order->payment_status) ?>
                                    </span>
                                </td>
                                <td><?= date('Y-m-d', strtotime($order->created_at)) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No orders for this month</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print Report
                    </button>
                    <a href="/reports" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>