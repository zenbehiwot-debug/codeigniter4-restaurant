<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Create Order' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <?= view('partials/navbar') ?>
    
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="bi bi-plus-circle"></i> New Order</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($validation) && $validation->getErrors()): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($validation->getErrors() as $error): ?>
                                    <div><?= $error ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form action="/orders/store" method="post">
                            <?= csrf_field() ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="table_id" class="form-label">Table *</label>
                                        <select class="form-select" id="table_id" name="table_id" required>
                                            <option value="">Select Table</option>
                                            <?php foreach ($tables as $table): ?>
                                                <option value="<?= $table->id ?>" <?= old('table_id') == $table->id ? 'selected' : '' ?>>
                                                    Table #<?= $table->table_number ?> (Capacity: <?= $table->capacity ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="customer_name" class="form-label">Customer Name</label>
                                        <input type="text" class="form-control" id="customer_name" name="customer_name" 
                                               value="<?= old('customer_name') ?>" placeholder="Walk-in Customer">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="customer_phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="customer_phone" name="customer_phone" 
                                       value="<?= old('customer_phone') ?>" placeholder="Phone number (optional)">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cart-plus"></i> Create Order
                            </button>
                            <a href="/orders" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>