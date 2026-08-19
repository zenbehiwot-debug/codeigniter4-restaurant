<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-cart me-2"></i> Orders</h4>
    <div>
        <?php if (in_array(session()->get('role'), ['admin', 'cashier'])): ?>
        <a href="/orders/create" class="btn btn-success btn-sm rounded-pill">
            <i class="bi bi-plus-circle me-1"></i> New Order
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Alerts -->
<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filter by status -->
<div class="mb-3">
    <label class="form-label">Filter by Status:</label>
    <div class="btn-group" role="group">
        <a href="/orders" class="btn btn-outline-secondary btn-sm <?= !$status ? 'active' : '' ?>">All</a>
        <?php foreach ($statuses as $s): ?>
            <a href="/orders?status=<?= $s ?>" 
               class="btn btn-outline-<?= $s == 'completed' ? 'success' : ($s == 'cancelled' ? 'danger' : 'primary') ?> btn-sm
                      <?= $status == $s ? 'active' : '' ?>">
                <?= ucfirst($s) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Orders Table -->
<div class="card card-custom">
    <div class="card-body">
        <div class="table-responsive">
            <table id="ordersTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Table</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Time</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><strong><?= $order->order_number ?></strong></td>
                        <td><?= $order->table_number ?? '-' ?></td>
                        <td><?= $order->customer_name ?? 'Walk-in' ?></td>
                        <td>$<?= number_format($order->grand_total, 2) ?></td>
                        <td>
                            <span class="badge bg-<?= $order->status == 'completed' ? 'success' : 
                                                     ($order->status == 'cancelled' ? 'danger' : 
                                                     ($order->status == 'preparing' ? 'warning' : 
                                                     ($order->status == 'ready' ? 'info' : 'primary'))) ?>">
                                <?= ucfirst($order->status) ?>
                            </span>
                        </td>
                        
                        <!-- LIVE 30-SECOND COUNTDOWN TIMER -->
                        <td>
                            <?php if ($order->status == 'preparing'): ?>
                                <span class="badge bg-warning text-dark" id="timer_<?= $order->id ?>">
                                    <i class="fas fa-clock me-1"></i> 30s
                                </span>
                                <script>
                                    // Start countdown for this order
                                    let seconds_<?= $order->id ?> = 30;
                                    let timer_<?= $order->id ?> = setInterval(function() {
                                        seconds_<?= $order->id ?>--;
                                        let el = document.getElementById('timer_<?= $order->id ?>');
                                        if (el) {
                                            el.innerHTML = '<i class="fas fa-clock me-1"></i> ' + seconds_<?= $order->id ?> + 's';
                                        }
                                        if (seconds_<?= $order->id ?> <= 0) {
                                            clearInterval(timer_<?= $order->id ?>);
                                            if (el) {
                                                el.className = 'badge bg-danger text-white';
                                                el.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Time\'s up!';
                                            }
                                        }
                                    }, 1000);
                                </script>
                            <?php elseif ($order->status == 'ready'): ?>
                                <span class="badge bg-success text-white">
                                    <i class="fas fa-check-circle me-1"></i> 0s
                                </span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <span class="badge bg-<?= $order->payment_status == 'paid' ? 'success' : 'danger' ?>">
                                <?= ucfirst($order->payment_status) ?>
                            </span>
                        </td>
                        <td><?= date('Y-m-d H:i', strtotime($order->created_at)) ?></td>
                        <td>
                            <!-- View Button -->
                            <a href="/orders/view/<?= $order->id ?>" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>

                            <!-- SIDE-BY-SIDE ACTIONS CONTAINER -->
                            <div class="d-flex gap-1 flex-wrap">
                                
                                <!-- KITCHEN ACTIONS -->
                                <?php if (session()->get('role') == 'kitchen'): ?>
                                    <?php if ($order->status == 'pending'): ?>
                                        <a href="/orders/start-cooking/<?= $order->id ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-play me-1"></i> Start
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($order->status == 'preparing'): ?>
                                        <a href="/orders/mark-ready/<?= $order->id ?>" class="btn btn-sm btn-success">
                                            <i class="fas fa-check me-1"></i> Ready
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <!-- WAITER/ADMIN ACTIONS -->
                                <?php if (in_array(session()->get('role'), ['admin', 'waiter'])): ?>
                                    <?php if ($order->status == 'ready'): ?>
                                        <a href="/orders/mark-completed/<?= $order->id ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-utensils me-1"></i> Serve
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <!-- ADMIN ONLY: CANCEL & PENDING BUTTONS -->
                                <?php if (session()->get('role') == 'admin' && $order->status != 'completed' && $order->status != 'cancelled'): ?>
                                    
                                    <!-- Move to Pending Button -->
                                    <?php if ($order->status != 'pending'): ?>
                                        <a href="/orders/move-pending/<?= $order->id ?>" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-undo me-1"></i> Pending
                                        </a>
                                    <?php endif; ?>

                                    <!-- Cancel Button -->
                                    <a href="/orders/cancel-order/<?= $order->id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this order?')">
                                        <i class="fas fa-times me-1"></i> Cancel
                                    </a>

                                <?php endif; ?>

                            </div>

                            <!-- Edit Button: Admin & Cashier -->
                            <?php if (in_array(session()->get('role'), ['admin', 'cashier']) && $order->status != 'completed' && $order->status != 'cancelled'): ?>
                            <a href="/orders/edit/<?= $order->id ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php endif; ?>
                            
                            <!-- Invoice Button: Admin & Cashier -->
                            <?php if (in_array(session()->get('role'), ['admin', 'cashier']) && $order->payment_status == 'unpaid' && $order->status == 'completed'): ?>
                            <a href="/orders/invoice/<?= $order->id ?>" class="btn btn-sm btn-success">
                                <i class="bi bi-credit-card"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        $('#ordersTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10
        });
    });
</script>

<?= $this->endSection() ?>