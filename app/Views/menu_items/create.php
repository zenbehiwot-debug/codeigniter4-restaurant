<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Add Menu Item' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-family: 'Poppins', sans-serif; }
        .card { border-radius: 20px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .card-header { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 20px 20px 0 0 !important; padding: 20px 25px; font-weight: 600; }
        .form-label { font-weight: 500; color: #333; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1px solid #e8ecf1; background: #f8f9fa; }
        .form-control:focus { border-color: #4facfe; box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.15); background: white; }
        .form-select { border-radius: 12px; padding: 12px 16px; border: 1px solid #e8ecf1; background: #f8f9fa; }
        .btn-primary { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none; border-radius: 50px; padding: 12px 30px; font-weight: 600; box-shadow: 0 4px 15px rgba(79, 172, 254, 0.3); }
        .btn-secondary { border-radius: 50px; padding: 12px 30px; font-weight: 600; }
        .is-invalid { border-color: #dc3545; }
        .text-danger { font-size: 13px; margin-top: 4px; }
    </style>
</head>
<body>
    <?= view('partials/navbar') ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-utensils me-2"></i> Add New Menu Item
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($validation) && $validation->getErrors()): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i> Please fix the errors below.
                            </div>
                        <?php endif; ?>

                        <form action="/menu/store" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-select <?= ($validation->hasError('category_id')) ? 'is-invalid' : '' ?>">
                                    <option value="">Select a category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category->id ?>" <?= old('category_id') == $category->id ? 'selected' : '' ?>>
                                            <?= esc($category->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($validation->hasError('category_id')): ?>
                                    <div class="text-danger"><?= $validation->getError('category_id') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label">Item Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control <?= ($validation->hasError('name')) ? 'is-invalid' : '' ?>" 
                                       placeholder="Enter item name" value="<?= old('name') ?>">
                                <?php if ($validation->hasError('name')): ?>
                                    <div class="text-danger"><?= $validation->getError('name') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3" 
                                          placeholder="Enter item description"><?= old('description') ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Price (ETB) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="price" id="price" class="form-control <?= ($validation->hasError('price')) ? 'is-invalid' : '' ?>" 
                                       placeholder="0.00" value="<?= old('price') ?>">
                                <?php if ($validation->hasError('price')): ?>
                                    <div class="text-danger"><?= $validation->getError('price') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="is_available" class="form-label">Status</label>
                                <select name="is_available" id="is_available" class="form-select">
                                    <option value="1">Available</option>
                                    <option value="0">Unavailable</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="/menu" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Save Menu Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>