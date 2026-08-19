<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="fas fa-utensils me-2"></i> Menu Items</h4>
    <a href="/menu/create" class="btn btn-primary btn-sm rounded-pill">
        <i class="fas fa-plus-circle me-1"></i> Add Menu Item
    </a>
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

<!-- Menu Items Table -->
<div class="card card-custom">
    <div class="card-body">
        <div class="table-responsive">
            <table id="menuItemsTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menu_items as $item): ?>
                    <tr>
                        <td><?= $item->id ?></td>
                        <td>
                            <?php if (!empty($item->image_url)): ?>
                                <img src="<?= base_url('images/' . $item->image_url) ?>" 
                                     alt="<?= $item->name ?>" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <span class="badge bg-secondary">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= $item->name ?></strong></td>
                        <td><?= $item->category_name ?? '-' ?></td>
                        <td>ETB <?= number_format($item->price, 2) ?></td>
                        <td>
                            <?php if ($item->is_available): ?>
                                <span class="badge bg-success">Available</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Unavailable</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/menu/edit/<?= $item->id ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <a href="/menu/toggle/<?= $item->id ?>" 
                               class="btn btn-sm btn-<?= $item->is_available ? 'warning' : 'success' ?>">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                            <a href="/menu/delete/<?= $item->id ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this item?')">
                                <i class="fas fa-trash"></i>
                            </a>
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
        $('#menuItemsTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10
        });
    });
</script>

<?= $this->endSection() ?>