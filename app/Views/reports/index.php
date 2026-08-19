<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4 text-white">
    <h4 class="fw-bold"><i class="bi bi-graph-up me-2"></i> Reports Dashboard</h4>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <!-- Today's Sales -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-primary"><i class="bi bi-currency-dollar"></i></div>
            <div class="number">$<?= number_format($today_sales->total_sales ?? 0, 2) ?></div>
            <div class="label">Today's Sales</div>
            <small style="color: rgba(255,255,255,0.5);"><?= $today_sales->total_orders ?? 0 ?> orders</small>
        </div>
    </div>
    
    <!-- Monthly Sales -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-success"><i class="bi bi-calendar-month"></i></div>
            <div class="number">$<?= number_format($monthly_sales->total_sales ?? 0, 2) ?></div>
            <div class="label">Monthly Sales</div>
            <small style="color: rgba(255,255,255,0.5);"><?= $monthly_sales->total_orders ?? 0 ?> orders</small>
        </div>
    </div>
    
    <!-- Total Orders -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-warning"><i class="bi bi-cart"></i></div>
            <div class="number"><?= count($today_orders) ?></div>
            <div class="label">Total Orders</div>
            <small style="color: rgba(255,255,255,0.5);">Today</small>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-info"><i class="bi bi-file-earmark-text"></i></div>
            <div class="label" style="font-size: 14px; color: rgba(255,255,255,0.8);">Reports</div>
            <div class="mt-2 d-grid gap-2">
                <a href="/reports/daily" class="btn btn-primary-custom btn-sm">Daily Report</a>
                <a href="/reports/monthly" class="btn btn-primary-custom btn-sm">Monthly Report</a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card card-custom">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2" style="color: #4facfe;"></i> Recent Orders Today</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Table</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($today_orders as $order): ?>
                    <tr>
                        <td><?= $order->order_number ?></td>
                        <td><?= $order->customer_name ?? 'Walk-in' ?></td>
                        <td>#<?= $order->table_id ?? 'N/A' ?></td>
                        <td>$<?= number_format($order->grand_total, 2) ?></td>
                        <td>
                            <span class="badge bg-<?= $order->status == 'completed' ? 'success' : 'primary' ?>">
                                <?= ucfirst($order->status) ?>
                            </span>
                        </td>
                        <td><?= date('H:i', strtotime($order->created_at)) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($today_orders)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">No orders today</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>