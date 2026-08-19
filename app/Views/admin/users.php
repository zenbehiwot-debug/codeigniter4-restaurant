<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="bi bi-people me-2"></i> User Management</h4>
    <a href="/admin/users/create" class="btn btn-primary btn-sm rounded-pill">
        <i class="bi bi-person-plus me-1"></i> Add User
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

<!-- Users Table -->
<div class="card card-custom">
    <div class="card-body">
        <div class="table-responsive">
            <table id="usersTable" class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user->id ?></td>
                        <td><strong><?= $user->username ?></strong></td>
                        <td><?= $user->email ?></td>
                        <td><?= $user->full_name ?></td>
                        <td>
                            <span class="badge bg-<?= $user->role == 'admin' ? 'danger' : 'info' ?>">
                                <?= ucfirst($user->role) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($user->is_active): ?>
                                <span class="badge bg-success">Active</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $user->last_login ? date('Y-m-d H:i', strtotime($user->last_login)) : 'Never' ?></td>
                        <td>
                            <a href="/admin/users/edit/<?= $user->id ?>" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($user->id != session()->get('user_id')): ?>
                                <a href="/admin/users/toggle/<?= $user->id ?>" 
                                   class="btn btn-sm btn-<?= $user->is_active ? 'warning' : 'success' ?>"
                                   onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-<?= $user->is_active ? 'ban' : 'check-circle' ?>"></i>
                                </a>
                                <a href="/admin/users/delete/<?= $user->id ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this user?')">
                                    <i class="bi bi-trash"></i>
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
        $('#usersTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10
        });
    });
</script>

<?= $this->endSection() ?>