<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= esc($order->order_number) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .invoice-box { background: white; border-radius: 16px; padding: 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width: 800px; margin: 30px auto; }
        .invoice-header { border-bottom: 2px solid #f0f2f5; padding-bottom: 20px; margin-bottom: 20px; }
        .invoice-title { font-size: 28px; font-weight: 700; color: #1a1a2e; }
        .restaurant-name { font-size: 18px; font-weight: 600; color: #4facfe; }
        .order-details { background: #f8f9fa; border-radius: 12px; padding: 15px 20px; margin-bottom: 20px; }
        .order-details p { margin-bottom: 5px; }
        .table th { background: #f8f9fa; font-weight: 600; }
        .total-row { border-top: 2px solid #333; font-size: 18px; font-weight: 700; padding-top: 10px; margin-top: 10px; }
        .btn-print { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50px; padding: 10px 30px; color: white; font-weight: 600; }
        .btn-back { border-radius: 50px; padding: 10px 30px; font-weight: 600; }
        @media print { .no-print { display: none !important; } body { background: white; } .invoice-box { box-shadow: none; margin: 0; padding: 20px; } }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navigation (Hidden when printing) -->
        <div class="no-print mt-4 d-flex justify-content-between">
            <a href="/billing" class="btn btn-secondary btn-back">
                <i class="fas fa-arrow-left me-2"></i> Back to Billing
            </a>
            <button onclick="window.print()" class="btn btn-print">
                <i class="fas fa-print me-2"></i> Print Receipt
            </button>
        </div>

        <div class="invoice-box">
            <!-- Header -->
            <div class="invoice-header d-flex justify-content-between align-items-center">
                <div>
                    <div class="restaurant-name"><i class="fas fa-utensils me-2"></i>Restaurant Management</div>
                    <div class="invoice-title">INVOICE</div>
                </div>
                <div class="text-end">
                    <div><strong>Order #</strong><br><?= esc($order->order_number) ?></div>
                    <div class="mt-2"><strong>Date</strong><br><?= date('F j, Y, g:i a', strtotime($order->created_at)) ?></div>
                </div>
            </div>

            <!-- Customer & Table Info -->
            <div class="order-details">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Customer:</strong> <?= esc($order->customer_name) ?></p>
                        <p><strong>Phone:</strong> <?= esc($order->customer_phone ?? '-') ?></p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p><strong>Table:</strong> #<?= esc($order->table_id) ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-warning text-dark"><?= ucfirst(esc($order->status)) ?></span></p>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?= esc($item->item_name) ?></td>
                            <td class="text-center"><?= esc($item->quantity) ?></td>
                            <td class="text-end">ETB <?= number_format($item->unit_price, 2) ?></td>
                            <td class="text-end">ETB <?= number_format($item->subtotal, 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Grand Total -->
            <div class="row mt-3">
                <div class="col-md-6 offset-md-6">
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span>ETB <?= number_format($order->grand_total, 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between total-row">
                        <span>Grand Total</span>
                        <span>ETB <?= number_format($order->grand_total, 2) ?></span>
                    </div>
                    <div class="mt-3 text-end">
                        <span class="badge bg-success fs-6">Payment: <?= ucfirst(esc($order->payment_status ?? 'unpaid')) ?></span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4 text-muted border-top pt-3">
                <small>Thank you for dining with us!</small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>