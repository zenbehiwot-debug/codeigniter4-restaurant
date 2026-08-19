<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top" style="background: rgba(26, 26, 46, 0.95) !important; backdrop-filter: blur(10px); border-bottom: 1px solid rgba(255,255,255,0.05);">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="fas fa-utensils me-2" style="color: #4facfe;"></i> <span style="font-weight: 700; font-size: 1.5rem;">Restaurant</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="/"><i class="fas fa-home me-1"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/about"><i class="fas fa-info-circle me-1"></i> About</a></li>
                <li class="nav-item"><a class="nav-link" href="/client/order"><i class="fas fa-utensil-spoon me-1"></i> Menu</a></li>
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php if (session()->get('role') != 'waiter'): ?><li class="nav-item"><a class="nav-link" href="/dashboard"><i class="fas fa-tachometer-alt me-1"></i> Dashboard</a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="/client"><i class="fas fa-cart-plus me-1"></i> Order</a></li>
                    <?php if (session()->get('role') == 'admin'): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="managementDropdown"><i class="fas fa-cogs me-1"></i> Management</a>
                        <ul class="dropdown-menu"><li><a class="dropdown-item" href="/categories">Categories</a></li><li><a class="dropdown-item" href="/menu">Menu Items</a></li><li><a class="dropdown-item" href="/tables">Tables</a></li></ul>
                    </li>
                    <?php endif; ?>
                    <?php if (in_array(session()->get('role'), ['admin', 'cashier', 'waiter', 'kitchen'])): ?><li class="nav-item"><a class="nav-link" href="/orders">Orders</a></li><?php endif; ?>
                    <?php if (session()->get('role') == 'admin'): ?><li class="nav-item"><a class="nav-link" href="/reports">Reports</a></li><li class="nav-item"><a class="nav-link" href="/admin/users">Users</a></li><?php endif; ?>
                <?php endif; ?>
                <?php if (session()->get('isLoggedIn')): ?>
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown"><i class="fas fa-user-circle"></i> <?= session()->get('full_name') ?></a>
                        <ul class="dropdown-menu"><li><a class="dropdown-item" href="/profile">Profile</a></li><li><hr class="dropdown-divider"></li><li><a class="dropdown-item text-danger" href="/logout">Logout</a></li></ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3"><a class="nav-link btn btn-outline-success px-4 rounded-pill" href="/login"><i class="fas fa-sign-in-alt me-2"></i> Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>