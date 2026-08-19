<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ---------------- ANIMATED BACKGROUND ---------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            /* THIS IS THE ANIMATED GRADIENT BACKGROUND */
            background: linear-gradient(-45deg, #1a1a2e, #16213e, #0f3460, #16213e);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* ---------------- SIDEBAR (KEEP EXISTING STYLES) ---------------- */
        .sidebar {
            min-height: 100vh;
            background: #1a1a2e; /* Dark sidebar to match the theme */
            color: white;
            box-shadow: 4px 0 15px rgba(0,0,0,0.3);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin-bottom: 5px;
        }
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            color: white;
            background: #4facfe;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }
        .sidebar .nav-link i { margin-right: 10px; width: 25px; text-align: center; }

        /* ---------------- DASHBOARD MAIN CONTENT ---------------- */
        .main-content {
            padding: 30px;
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ---------------- GLASS CARDS (KEEP YOUR EXISTING DATA) ---------------- */
        .stat-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            color: white;
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            border-color: #4facfe;
            box-shadow: 0 8px 30px rgba(79, 172, 254, 0.2);
        }
        .stat-card .stat-icon {
            font-size: 32px;
            color: #4facfe;
        }
        .stat-card .stat-number {
            font-size: 32px;
            font-weight: 700;
        }
        .stat-card .stat-label {
            color: rgba(255,255,255,0.6);
            font-size: 14px;
        }

        /* ---------------- RECENT ORDERS TABLE ---------------- */
        .glass-table-container {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(15px);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .glass-table-container h5 {
            color: white;
            font-weight: 700;
        }
        .glass-table-container table {
            color: rgba(255,255,255,0.8);
        }
        .glass-table-container table thead th {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.6);
        }
        .glass-table-container table td {
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        
        .status-badge { padding: 5px 12px; border-radius: 50px; font-size: 12px; font-weight: 600; }
        .status-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        .status-preparing { background: rgba(23, 162, 184, 0.2); color: #17a2b8; }
        .status-ready { background: rgba(40, 167, 69, 0.2); color: #28a745; }
        .status-completed { background: rgba(40, 167, 69, 0.2); color: #28a745; }

        /* ---------------- LOGOUT BUTTON IN SIDEBAR ---------------- */
        .logout-link {
            color: #ff6b6b !important;
        }
        .logout-link:hover {
            background: rgba(255, 107, 107, 0.2) !important;
            color: #ff6b6b !important;
        }

        @media (max-width: 768px) {
            .sidebar { min-height: auto; padding-bottom: 20px; }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <div class="text-center mb-4">
                    <h4 class="fw-bold"><i class="fas fa-utensils" style="color: #4facfe;"></i> RMS</h4>
                    <small style="color: rgba(255,255,255,0.5);">Restaurant Management</small>
                </div>
                
                <nav class="nav flex-column">
                    <a class="nav-link active" href="/admin/dashboard"><i class="fas fa-chart-pie"></i> Dashboard</a>
                    <a class="nav-link" href="/categories"><i class="fas fa-tags"></i> Categories</a>
                    <a class="nav-link" href="/menu"><i class="fas fa-utensils"></i> Menu Items</a>
                    <a class="nav-link" href="/tables"><i class="fas fa-chair"></i> Tables</a>
                    <a class="nav-link" href="/orders"><i class="fas fa-shopping-cart"></i> Orders <span class="badge bg-danger rounded-pill float-end" style="font-size: 10px;">50</span></a>
                    <a class="nav-link" href="/billing"><i class="fas fa-file-invoice-dollar"></i> Billing</a>
                    <a class="nav-link" href="/reports"><i class="fas fa-chart-line"></i> Sales Reports</a>
                    <a class="nav-link" href="/admin/users"><i class="fas fa-users"></i> Users</a>
                    <a class="nav-link logout-link mt-4" href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="text-white fw-bold">Dashboard</h2>
                        <small style="color: rgba(255,255,255,0.6);"><?= date('l, j F Y') ?></small>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="text-white me-3"><i class="fas fa-user-circle me-2"></i> Administrator</span>
                        <div style="width: 40px; height: 40px; background: #4facfe; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">A</div>
                    </div>
                </div>

                <!-- Stat Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-number">32</div>
                                    <div class="stat-label">Total Menu Items</div>
                                </div>
                                <div class="stat-icon"><i class="fas fa-utensils"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-number">13</div>
                                    <div class="stat-label">Total Tables</div>
                                </div>
                                <div class="stat-icon"><i class="fas fa-chair"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-number">5</div>
                                    <div class="stat-label">Today's Orders</div>
                                </div>
                                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="stat-number">ETB 0.00</div>
                                    <div class="stat-label">Today's Revenue</div>
                                </div>
                                <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders & Available Tables -->
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="glass-table-container">
                            <h5 class="mb-3"><i class="fas fa-clock me-2" style="color: #4facfe;"></i> Recent Orders</h5>
                            <div class="table-responsive">
                                <table class="table">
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
                                        <tr>
                                            <td>ORD202608130005</td>
                                            <td>#10</td>
                                            <td>hiwot</td>
                                            <td>ETB 1,100.00</td>
                                            <td><span class="status-badge status-pending">Pending</span></td>
                                        </tr>
                                        <tr>
                                            <td>ORD202608130004</td>
                                            <td>#10</td>
                                            <td>hiwot</td>
                                            <td>ETB 0.00</td>
                                            <td><span class="status-badge status-pending">Pending</span></td>
                                        </tr>
                                        <tr>
                                            <td>ORD202608130003</td>
                                            <td>#9</td>
                                            <td>hewan</td>
                                            <td>ETB 0.00</td>
                                            <td><span class="status-badge status-pending">Pending</span></td>
                                        </tr>
                                        <tr>
                                            <td>ORD202608130002</td>
                                            <td>#12</td>
                                            <td>hiwot</td>
                                            <td>ETB 500.00</td>
                                            <td><span class="status-badge status-pending">Pending</span></td>
                                        </tr>
                                        <tr>
                                            <td>ORD202608120028</td>
                                            <td>#11</td>
                                            <td>hiwot</td>
                                            <td>ETB 500.00</td>
                                            <td><span class="status-badge status-preparing">Preparing</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="glass-table-container">
                            <h5 class="mb-3"><i class="fas fa-chair me-2" style="color: #28a745;"></i> Available Tables</h5>
                            <div class="text-center py-5" style="color: rgba(255,255,255,0.3);">
                                <i class="fas fa-chair" style="font-size: 48px; margin-bottom: 15px;"></i>
                                <p>No tables available right now</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>