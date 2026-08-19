<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-family: 'Poppins', sans-serif; }
        .card { border-radius: 20px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px 20px 0 0 !important; padding: 20px 25px; font-weight: 600; }
        .form-label { font-weight: 500; color: #333; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1px solid #e8ecf1; background: #f8f9fa; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15); background: white; }
        .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; border-radius: 50px; padding: 12px 30px; font-weight: 600; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); }
        .btn-secondary { border-radius: 50px; padding: 12px 30px; font-weight: 600; }
        .is-invalid { border-color: #dc3545; }
        .text-danger { font-size: 13px; margin-top: 4px; }
    </style>
</head>
<body>
    <?= view('partials/navbar') ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-edit me-2"></i> Edit Table
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($validation) && $validation->getErrors()): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i> Please fix the errors below.
                            </div>
                        <?php endif; ?>

                        <form action="/tables/update/<?= $table->id ?>" method="POST">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="table_number" class="form-label">Table Number <span class="text-danger">*</span></label>
                                <input type="number" name="table_number" id="table_number" class="form-control <?= ($validation->hasError('table_number')) ? 'is-invalid' : '' ?>" 
                                       placeholder="Enter table number" value="<?= old('table_number', $table->table_number) ?>">
                                <?php if ($validation->hasError('table_number')): ?>
                                    <div class="text-danger"><?= $validation->getError('table_number') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="capacity" class="form-label">Capacity (Seats) <span class="text-danger">*</span></label>
                                <input type="number" name="capacity" id="capacity" class="form-control <?= ($validation->hasError('capacity')) ? 'is-invalid' : '' ?>" 
                                       placeholder="Enter capacity" value="<?= old('capacity', $table->capacity) ?>">
                                <?php if ($validation->hasError('capacity')): ?>
                                    <div class="text-danger"><?= $validation->getError('capacity') ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="/tables" class="btn btn-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Update Table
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