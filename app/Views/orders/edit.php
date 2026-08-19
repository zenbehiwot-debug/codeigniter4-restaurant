<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Edit Order' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <?= view('partials/navbar') ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4><i class="bi bi-pencil-square"></i> Edit Order #<?= $order->order_number ?></h4>
                        <span class="badge bg-<?= $order->status == 'completed' ? 'success' : 'primary' ?>">
                            <?= ucfirst($order->status) ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Table:</strong> #<?= $order->table_number ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Customer:</strong> <?= $order->customer_name ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Total:</strong> $<?= number_format($order->grand_total, 2) ?>
                            </div>
                        </div>
                        
                        <hr>
                        <h5>Add Items</h5>

                        <div class="row g-3 mb-4">
                            <?php foreach ($menu_items as $item): ?>
                            <div class="col-6 col-md-4">
                                <div class="card h-100 p-2">
                                    <div class="card-body p-2 text-center">
                                        <h6 class="mb-1"><?= $item->name ?></h6>
                                        <small class="text-muted">$<?= number_format($item->price, 2) ?></small>
                                        <button class="btn btn-sm btn-success w-100 mt-2 add-item-btn"
                                                data-order-id="<?= $order->id ?>"
                                                data-menu-item-id="<?= $item->id ?>">
                                            Add
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <hr>
                        <h5>Current Items</h5>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="orderItemsContainer">
                                <?php foreach ($order_items as $item): ?>
                                <tr id="item-<?= $item->id ?>">
                                    <td><?= $item->item_name ?></td>
                                    <td>$<?= number_format($item->unit_price, 2) ?></td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm qty-input" 
                                               style="width:70px;" value="<?= $item->quantity ?>"
                                               data-item-id="<?= $item->id ?>"
                                               data-order-id="<?= $order->id ?>">
                                    </td>
                                    <td>$<?= number_format($item->subtotal, 2) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-danger remove-item-btn"
                                                data-item-id="<?= $item->id ?>"
                                                data-order-id="<?= $order->id ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-end mt-3">
                            <a href="/orders" class="btn btn-secondary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================ -->
    <!-- JAVASCRIPT WITH CACHE-BUSTING & ERROR LOGGING -->
    <!-- ============================================ -->
    <!-- Added '?ver=1' to force browser to reload the script -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js?ver=1"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js?ver=1"></script>
    <script>
        $(document).ready(function() {
            // ============================================
            // ADD ITEM
            // ============================================
            $('.add-item-btn').click(function() {
                let orderId = $(this).data('order-id');
                let menuItemId = $(this).data('menu-item-id');
                let btn = $(this);
                btn.html('<span class="spinner-border spinner-border-sm"></span>');

                $.ajax({
                    url: '/orders/add-item',
                    type: 'POST',
                    data: {
                        order_id: orderId,
                        menu_item_id: menuItemId,
                        quantity: 1,
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    },
                    success: function(res) {
                        if (res.success) location.reload();
                        else alert(res.message);
                    },
                    error: function(xhr) { 
                        // This will show the real error from the server
                        alert('Server Error: ' + xhr.status + ' - ' + xhr.statusText);
                        console.log(xhr.responseText);
                    },
                    complete: function() { 
                        btn.html('Add'); 
                    }
                });
            });

            // ============================================
            // REMOVE ITEM
            // ============================================
            $('.remove-item-btn').click(function() {
                if (!confirm('Remove this item?')) return;
                let itemId = $(this).data('item-id');
                let orderId = $(this).data('order-id');
                let row = $('#item-' + itemId);

                $.ajax({
                    url: '/orders/remove-item',
                    type: 'POST',
                    data: {
                        item_id: itemId,
                        order_id: orderId,
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    },
                    success: function(res) {
                        if (res.success) row.remove();
                        else alert(res.message);
                    },
                    error: function() { 
                        alert('Error removing item.'); 
                    }
                });
            });

            // ============================================
            // UPDATE QUANTITY
            // ============================================
            $('.qty-input').change(function() {
                let itemId = $(this).data('item-id');
                let orderId = $(this).data('order-id');
                let qty = $(this).val();

                $.ajax({
                    url: '/orders/update-quantity',
                    type: 'POST',
                    data: {
                        item_id: itemId,
                        order_id: orderId,
                        quantity: qty,
                        '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
                    },
                    success: function(res) {
                        if (res.success) location.reload();
                        else alert(res.message);
                    },
                    error: function() { 
                        alert('Error updating quantity.'); 
                    }
                });
            });
        });
    </script>
</body>
</html>