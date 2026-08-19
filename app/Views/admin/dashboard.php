<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4 text-white">
    <div>
        <h2 class="fw-bold text-glow">Dashboard</h2>
        <small style="color: rgba(255,255,255,0.5);"><?= date('l, j F Y') ?></small>
    </div>
    <div class="d-flex align-items-center">
        <span class="me-3"><i class="fas fa-user-circle me-2"></i> Administrator</span>
        <div style="width: 40px; height: 40px; background: #4facfe; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; box-shadow: 0 0 20px rgba(79, 172, 254, 0.3);">A</div>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-primary"><i class="fas fa-utensils"></i></div>
            <div class="number"><?= $total_menu_items ?? 0 ?></div>
            <div class="label">Total Menu Items</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-success"><i class="fas fa-table"></i></div>
            <div class="number"><?= $total_tables ?? 0 ?></div>
            <div class="label">Total Tables</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-warning"><i class="fas fa-shopping-cart"></i></div>
            <div class="number"><?= $today_orders ?? 0 ?></div>
            <div class="label">Today's Orders</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon text-danger"><i class="fas fa-dollar-sign"></i></div>
            <div class="number">ETB <?= number_format($today_sales ?? 0, 2) ?></div>
            <div class="label">Today's Revenue</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card card-custom">
            <div class="card-header">
                <i class="fas fa-clock me-2" style="color: #4facfe;"></i> Recent Orders
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Table</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders ?? [] as $order): ?>
                            <tr>
                                <td><?= $order->order_number ?></td>
                                <td>#<?= $order->table_id ?></td>
                                <td><?= $order->customer_name ?? 'Walk-in' ?></td>
                                <td>ETB <?= number_format($order->grand_total, 2) ?></td>
                                <td>
                                    <span class="badge bg-<?= $order->status == 'completed' ? 'success' : 'warning' ?>">
                                        <?= ucfirst($order->status) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-custom">
            <div class="card-header">
                <i class="fas fa-users me-2" style="color: #28a745;"></i> Available Tables
            </div>
            <div class="card-body">
                <?php foreach ($available_tables ?? [] as $table): ?>
                <div class="d-flex justify-content-between align-items-center p-2 border-bottom" style="border-color: rgba(255,255,255,0.05) !important;">
                    <span style="color: rgba(255,255,255,0.8);">Table #<?= $table->table_number ?></span>
                    <span class="badge bg-success">Available</span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>