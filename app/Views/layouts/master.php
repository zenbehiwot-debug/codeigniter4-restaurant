<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Restaurant' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        /* ---------------- GLOBAL & CREAM BACKGROUND ---------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { 
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #FDFBF7; /* Soft Cream Color */
            background-attachment: fixed;
            min-height: 100vh;
        }
        
        /* ---------------- CONNECTED WRAPPER ---------------- */
        .main-wrapper {
            display: flex;
            flex-direction: column;
            width: 100%;
            min-height: 100vh;
        }
        
        /* ---------------- CARD STYLING FOR CREAM THEME ---------------- */
        .card {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f0f0f0;
            font-weight: 600;
        }
        .table {
            background: #ffffff;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }
        .btn-primary-custom:hover { 
            color: white; 
            transform: scale(1.02);
            box-shadow: 0 6px 25px rgba(79, 172, 254, 0.4);
        }
        
        /* ---------------- OVERRIDE DARK TEXT ON PUBLIC PAGES ---------------- */
        .text-white-override {
            color: #333 !important;
        }
        h1, h2, h3, h4, h5, h6, p, span {
            color: #333;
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
        @media (max-width: 768px) {
            .main-content { padding: 15px; }
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <!-- Load the Navbar -->
        <?= view('partials/navbar') ?>
        
        <!-- Page Content -->
        <div class="container-fluid p-4" style="flex: 1;">
            <?= $this->renderSection('content') ?>
        </div>
        
        <!-- Load the Footer -->
        <?= view('partials/footer') ?>
    </div>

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