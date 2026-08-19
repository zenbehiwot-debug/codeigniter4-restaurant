<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="fas fa-chair me-2"></i> Tables</h4>
    <a href="/tables/create" class="btn btn-primary btn-sm rounded-pill">
        <i class="fas fa-plus-circle me-1"></i> Add Table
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

<!-- Tables Table -->
<div class="card card-custom">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tablesTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Table #</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tables as $table): ?>
                    <tr>
                        <td><?= $table->id ?></td>
                        <td><strong><?= $table->table_number ?></strong></td>
                        <td><?= $table->capacity ?> seats</td>
                        <td>
                            <?php if ($table->status == 'available'): ?>
                                <span class="badge bg-success">Available</span>
                            <?php elseif ($table->status == 'occupied'): ?>
                                <span class="badge bg-danger">Occupied</span>
                            <?php elseif ($table->status == 'reserved'): ?>
                                <span class="badge bg-warning text-dark">Reserved</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Maintenance</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($table->is_active): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="/tables/edit/<?= $table->id ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="/tables/delete/<?= $table->id ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this table?')">
                                <i class="bi bi-trash"></i>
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
        $('#tablesTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10
        });
    });
</script>

<?= $this->endSection() ?>