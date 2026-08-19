<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .success-card {
            background: white;
            border-radius: 24px;
            padding: 50px 40px;
            max-width: 550px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            text-align: center;
            border: 1px solid rgba(0,0,0,0.04);
        }
        .success-icon {
            font-size: 70px;
            color: #28a745;
            background: rgba(40, 167, 69, 0.1);
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px auto;
        }
        h1 {
            font-weight: 700;
            font-size: 28px;
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        .subtitle {
            color: #888;
            margin-bottom: 30px;
        }
        .order-details {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 20px;
            text-align: left;
            margin-bottom: 30px;
        }
        .order-details strong {
            color: #1a1a2e;
        }
        .order-details .row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e8ecf1;
        }
        .order-details .row:last-child {
            border-bottom: none;
        }
        .btn-back {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            border-radius: 50px;
            padding: 14px;
            color: white;
            font-weight: 700;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3);
        }
        .btn-back:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 172, 254, 0.4);
        }
    </style>
</head>
<body>
    <div class="success-card">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1>Order Successful! 🎉</h1>
        <p class="subtitle">Thank you for your order. We are preparing your food!</p>
        
        <div class="order-details">
            <div class="row">
                <strong>Order #</strong>
                <span><?= esc($order->order_number) ?></span>
            </div>
            <div class="row">
                <strong>Payment Method</strong>
                <span><?= ucfirst(esc($payment->payment_method ?? 'Cash')) ?></span>
            </div>
            <div class="row">
                <strong>Total Amount</strong>
                <span>ETB <?= number_format($order->grand_total, 2) ?></span>
            </div>
        </div>
        
        <a href="/client" class="btn-back">
            <i class="fas fa-utensils me-2"></i> Start a New Order
        </a>
    </div>
</body>
</html>