<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Panel' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        /* ---------------- GLOBAL & SIDEBAR/Topbar BACKGROUND ---------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { 
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        /* ---------------- CONNECTED LAYOUT ---------------- */
        .admin-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            overflow: hidden;
        }
        
        /* ---------------- SIDEBAR (Attached) ---------------- */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            flex-shrink: 0;
            background: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(10px);
            color: white;
            padding: 0;
            display: flex;
            flex-direction: column;
            transition: left 0.3s ease-in-out; /* Smooth slide animation */
            z-index: 1000;
        }
        .sidebar .brand {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 0;
        }
        .sidebar .brand h3 {
            color: #fff;
            font-weight: 700;
            text-shadow: 0 0 20px rgba(79, 172, 254, 0.3);
        }
        .sidebar .brand span { color: #4facfe; }
        .sidebar .nav-items-container {
            padding: 20px 0;
        }
        .sidebar .nav-item {
            padding: 12px 25px;
            margin: 5px 15px;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .sidebar .nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.1);
        }
        .sidebar .nav-item.active {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            box-shadow: 0 5px 20px rgba(79, 172, 254, 0.4);
        }
        .sidebar .nav-item i { width: 20px; font-size: 18px; }
        .sidebar .nav-item .badge {
            margin-left: auto;
            background: rgba(255,255,255,0.2);
            color: #fff;
        }
        
        /* ============================================================ */
        /* MAIN CONTENT (Cream Background)                              */
        /* ============================================================ */
        .main-content {
            flex: 1;
            padding: 25px;
            padding-top: 0;
            min-height: 100vh;
            background: #FDFBF7;
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* ---------------- TOPBAR (Dark Blue) ---------------- */
        .topbar {
            background: rgba(26, 26, 46, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.05);
            border-top-left-radius: 0;
            border-top-right-radius: 12px;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            padding: 15px 30px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
        }
        .topbar .page-title h4 { margin: 0; font-weight: 600; }
        .topbar .page-title small { color: rgba(255,255,255,0.6); }
        .topbar .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            color: rgba(255,255,255,0.8);
        }
        .topbar .user-info .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            box-shadow: 0 0 20px rgba(79, 172, 254, 0.3);
        }

        /* ============================================================ */
        /* HAMBURGER MENU BUTTON (3 Slash Lines)                         */
        /* ============================================================ */
        .sidebar-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 8px;
            padding: 8px 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 10px;
        }
        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        /* ============================================================ */
        
        /* ---------------- SUB-NAV (Horizontal Menu) ---------------- */
        .sub-nav {
            background: #ffffff;
            border: 1px solid #f0f0f0;
            border-radius: 12px;
            padding: 12px 25px;
            margin-bottom: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            align-items: center;
        }
        .sub-nav .nav-link {
            color: #555;
            font-weight: 500;
            padding: 5px 15px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .sub-nav .nav-link:hover {
            background: rgba(79, 172, 254, 0.1);
            color: #4facfe;
        }
        .sub-nav .nav-link.active {
            background: #4facfe;
            color: white;
            box-shadow: 0 4px 10px rgba(79, 172, 254, 0.3);
        }
        .sub-nav .nav-link i { margin-right: 5px; }
        
        /* ---------------- STAT CARDS ---------------- */
        .stat-card {
            background: #ffffff;
            border: 1px solid #f0f0f0;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: #333;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        .stat-card .icon { font-size: 30px; margin-bottom: 10px; color: #4facfe; }
        .stat-card .number { font-size: 28px; font-weight: 700; }
        .stat-card .label { color: #666; font-size: 14px; }
        
        /* ---------------- CUSTOM CARDS ---------------- */
        .card-custom {
            background: #ffffff;
            border: 1px solid #f0f0f0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            color: #333;
            height: 100%;
        }
        .card-custom .card-header {
            background: transparent;
            border-bottom: 1px solid #eee;
            padding: 20px 25px;
            font-weight: 600;
            color: #333;
        }
        .card-custom .card-body { padding: 25px; color: #333; }
        .card-custom table { color: #333; }
        .card-custom table th {
            border-bottom: 1px solid #eee;
            color: #666;
        }
        .card-custom table td {
            border-bottom: 1px solid #f5f5f5;
            transition: all 0.2s ease;
        }
        .card-custom table tr:hover td {
            background: rgba(79, 172, 254, 0.05);
        }

        /* ---------------- DATA TABLE OVERRIDE ---------------- */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: #ffffff !important;
            border: 1px solid #ddd !important;
            color: #333 !important;
            border-radius: 8px !important;
            padding: 5px 10px !important;
        }
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #333 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #4facfe !important;
            border: none !important;
            color: white !important;
        }
        
        /* ---------------- RESPONSIVE ---------------- */
        @media (max-width: 992px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -260px;
                height: 100vh;
                transition: left 0.3s ease;
                box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            }
            .sidebar.open {
                left: 0;
            }
            .main-content { padding: 15px; padding-top: 15px; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            .sidebar-overlay.active {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }
            .topbar { flex-direction: column; gap: 10px; text-align: center; border-top-left-radius: 12px; }
            .sub-nav { justify-content: center; }
        }
        
        /* ---------------- BUTTONS ---------------- */
        .btn-primary-custom {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover { 
            color: white; 
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(79, 172, 254, 0.4);
        }
    </style>
</head>
<body>

    <!-- CONNECTED WRAPPER -->
    <div class="admin-wrapper">
        
        <!-- SIDEBAR -->
        <div class="sidebar" id="adminSidebar">
            <div class="brand">
                <h3>🍽️ <span>RMS</span></h3>
                <small style="color: rgba(255,255,255,0.4);">Restaurant Management</small>
            </div>
            
            <div class="nav-items-container">
                <a href="/dashboard" class="nav-item <?= $active == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="/categories" class="nav-item <?= $active == 'categories' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i>
                    <span>Categories</span>
                </a>
                
                <a href="/menu" class="nav-item <?= $active == 'menu' ? 'active' : '' ?>">
                    <i class="fas fa-utensils"></i>
                    <span>Menu Items</span>
                </a>
                
                <a href="/tables" class="nav-item <?= $active == 'tables' ? 'active' : '' ?>">
                    <i class="fas fa-table"></i>
                    <span>Tables</span>
                </a>
                
                <a href="/orders" class="nav-item <?= $active == 'orders' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                    <span class="badge"><?= $pending_orders ?? 0 ?></span>
                </a>
                
                <a href="/billing" class="nav-item <?= $active == 'billing' ? 'active' : '' ?>">
                    <i class="fas fa-credit-card"></i>
                    <span>Billing</span>
                </a>
                
                <a href="/reports" class="nav-item <?= $active == 'reports' ? 'active' : '' ?>">
                    <i class="fas fa-chart-bar"></i>
                    <span>Sales Reports</span>
                </a>
                
                <a href="/admin/users" class="nav-item <?= $active == 'users' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                
                <a href="/logout" class="nav-item" style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
        
        <!-- OVERLAY (For mobile menu) -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
        
        <!-- MAIN CONTENT -->
        <div class="main-content">
            <!-- TOPBAR -->
            <div class="topbar">
                <div class="d-flex align-items-center gap-2">
                    <!-- HAMBURGER TOGGLE BUTTON WITH DIRECT JAVASCRIPT -->
                    <button class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('open'); document.getElementById('sidebarOverlay').classList.toggle('active');">
                        <i class="fas fa-bars fa-lg"></i>
                    </button>
                    <div class="page-title">
                        <h4><?= $title ?? 'Dashboard' ?></h4>
                        <small><?= date('l, d F Y') ?></small>
                    </div>
                </div>
                <div class="user-info">
                    <span><i class="fas fa-user-circle"></i> <?= session()->get('full_name') ?></span>
                    <div class="avatar"><?= substr(session()->get('full_name'), 0, 1) ?></div>
                </div>
            </div>

            <!-- HORIZONTAL SUB-MENU -->
            <div class="sub-nav">
                <span style="font-weight: 600; color: #555;">Quick Links:</span>
                <a href="/dashboard" class="nav-link <?= $active == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-chart-pie me-1"></i> Dashboard
                </a>
                <a href="/categories" class="nav-link <?= $active == 'categories' ? 'active' : '' ?>">
                    <i class="fas fa-tags me-1"></i> Categories
                </a>
                <a href="/menu" class="nav-link <?= $active == 'menu' ? 'active' : '' ?>">
                    <i class="fas fa-utensils me-1"></i> Menu Items
                </a>
                <a href="/tables" class="nav-link <?= $active == 'tables' ? 'active' : '' ?>">
                    <i class="fas fa-table me-1"></i> Tables
                </a>
                <a href="/orders" class="nav-link <?= $active == 'orders' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart me-1"></i> Orders
                </a>
                <a href="/billing" class="nav-link <?= $active == 'billing' ? 'active' : '' ?>">
                    <i class="fas fa-credit-card me-1"></i> Billing
                </a>
                <a href="/reports" class="nav-link <?= $active == 'reports' ? 'active' : '' ?>">
                    <i class="fas fa-chart-bar me-1"></i> Reports
                </a>
            </div>
            
            <!-- CONTENT -->
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <!-- EXTRA JAVASCRIPT (Just in case) -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar) sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar) sidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('active');
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.table-datatable').DataTable({
                pageLength: 10,
                responsive: true,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries"
                }
            });
        });
    </script>
</body>
</html>