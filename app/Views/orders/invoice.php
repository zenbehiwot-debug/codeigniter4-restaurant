<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Invoice' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        @media print {
            .no-print { display: none !important; }
            .invoice-container { margin: 0; padding: 20px; }
            body { background: white; }
        }
        .invoice-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .invoice-header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .invoice-header h2 {
            color: #333;
            font-weight: 700;
        }
        .invoice-header p {
            color: #666;
        }
        .invoice-details {
            margin-bottom: 20px;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .invoice-table th {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: left;
        }
        .invoice-table td {
            border: 1px solid #dee2e6;
            padding: 10px;
        }
        .invoice-total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
        }
        .invoice-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="invoice-container" id="invoice">
        <div class="invoice-header">
            <h2>🍽️ Restaurant Management</h2>
            <p>123 Main Street, City, State 12345<br>
            Phone: (555) 123-4567 | Email: info@restaurant.com</p>
        </div>
        
        <div class="invoice-details">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Invoice #:</strong> <?= $order->order_number ?></p>
                    <p><strong>Date:</strong> <?= date('Y-m-d H:i:s', strtotime($order->created_at)) ?></p>
                    <p><strong>Table:</strong> #<?= $order->table_number ?? 'N/A' ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Customer:</strong> <?= $order->customer_name ?? 'Walk-in' ?></p>
                    <p><strong>Phone:</strong> <?= $order->customer_phone ?? 'N/A' ?></p>
                    <p><strong>Cashier:</strong> <?= session()->get('full_name') ?></p>
                </div>
            </div>
        </div>
        
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                <tr>
                    <td><?= $item->item_name ?></td>
                    <td>$<?= number_format($item->unit_price, 2) ?></td>
                    <td><?= $item->quantity ?></td>
                    <td>$<?= number_format($item->subtotal, 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td><strong>$<?= number_format($order->grand_total, 2) ?></strong></td>
                </tr>
                <?php if ($payment): ?>
                <tr>
                    <td colspan="3" class="text-end"><strong>Payment Method:</strong></td>
                    <td><?= ucfirst($payment->payment_method) ?></td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end"><strong>Payment Status:</strong></td>
                    <td><span class="badge bg-success"><?= ucfirst($payment->payment_status) ?></span></td>
                </tr>
                <?php endif; ?>
            </tfoot>
        </table>
        
        <div class="invoice-footer">
            <p><strong>Thank you for dining with us!</strong></p>
            <p>Please come again!</p>
        </div>
    </div>
    
    <div class="text-center no-print mt-3">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="bi bi-printer"></i> Print Invoice
        </button>
        <a href="/orders" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Orders
        </a>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>