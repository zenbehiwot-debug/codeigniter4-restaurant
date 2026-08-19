<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login - Restaurant Ordering' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        /* ---------------- GLOBAL & BACKGROUND ---------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            padding: 20px;
            animation: bgFade 1.5s ease-in-out;
        }

        @keyframes bgFade {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        /* ---------------- CARD CONTAINER ---------------- */
        .login-container { 
            width: 100%; 
            max-width: 480px; 
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(60px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* ---------------- GLASSMORPHISM CARD ---------------- */
        .login-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 45px 40px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .login-card:hover {
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.6);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* ---------------- GLOWING ICON ---------------- */
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header .icon {
            font-size: 70px;
            display: block;
            margin-bottom: 10px;
            color: #4facfe;
            filter: drop-shadow(0 0 15px rgba(79, 172, 254, 0.3));
            animation: pulseGlow 2.5s infinite ease-in-out;
        }

        @keyframes pulseGlow {
            0% { transform: scale(1); filter: drop-shadow(0 0 10px rgba(79, 172, 254, 0.3)); }
            50% { transform: scale(1.1); filter: drop-shadow(0 0 30px rgba(79, 172, 254, 0.7)); }
            100% { transform: scale(1); filter: drop-shadow(0 0 10px rgba(79, 172, 254, 0.3)); }
        }

        .login-header h2 { 
            color: #ffffff; 
            font-weight: 700; 
            margin-bottom: 5px; 
            text-shadow: 0 0 20px rgba(79, 172, 254, 0.2);
        }
        .login-header p { color: rgba(255,255,255,0.7); font-size: 14px; }

        /* ---------------- LUXURY INPUTS ---------------- */
        .form-label { 
            font-weight: 600; 
            color: rgba(255,255,255,0.9); 
            font-size: 14px; 
            letter-spacing: 0.5px;
        }
        .form-control, .form-select {
            border-radius: 15px;
            padding: 14px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            transition: all 0.4s ease;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
        }
        .form-control::placeholder, .form-select::placeholder { color: rgba(255,255,255,0.5); }
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #4facfe;
            box-shadow: 0 0 20px rgba(79, 172, 254, 0.3);
            color: white;
            transform: scale(1.02);
        }
        .form-select option { color: #333; background: white; }

        /* ---------------- GLOWING LOGIN BUTTON ---------------- */
        .btn-start-order {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 50px;
            padding: 16px;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: all 0.4s ease;
            font-size: 18px;
            box-shadow: 0 0 20px rgba(40, 167, 69, 0.3);
            margin-top: 10px;
        }
        .btn-start-order:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 0 40px rgba(40, 167, 69, 0.6);
            color: white;
        }
        .btn-start-order:active { transform: scale(0.98); }

        /* ---------------- SECONDARY LOGOUT BUTTON ---------------- */
        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 14px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 15px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            margin-top: 12px;
        }
        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 10px 30px rgba(255,255,255,0.1);
        }

        /* ---------------- ALERTS ---------------- */
        .alert { 
            border-radius: 15px; 
            border: none; 
            padding: 12px 16px; 
            animation: slideUp 0.5s ease-out;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            color: white;
        }
        .alert-danger { border-left: 4px solid #ff6b6b; }
        .alert-success { border-left: 4px solid #28a745; }

        @media (max-width: 576px) {
            .login-card { padding: 30px 20px; }
            .login-header .icon { font-size: 50px; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <span class="icon"><i class="fas fa-lock"></i></span>
                <h2>Login</h2>
                <p>Enter your details to access the menu</p>
            </div>
            
            <!-- Error / Success Messages -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($validation) && $validation->getErrors()): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> Please fix the errors below.
                </div>
            <?php endif; ?>

            <!-- Start Order Form -->
            <form action="/client/start-order" method="POST">
                <?= csrf_field() ?>

                <!-- Select Table -->
                <div class="mb-3">
                    <label for="table_id" class="form-label">Select Table <span class="text-danger">*</span></label>
                    <select name="table_id" id="table_id" class="form-select <?= ($validation->hasError('table_id')) ? 'is-invalid' : '' ?>">
                        <option value="">Choose a table...</option>
                        <?php if (!empty($tables)): ?>
                            <?php foreach ($tables as $table): ?>
                                <option value="<?= $table->id ?>" <?= old('table_id') == $table->id ? 'selected' : '' ?>>
                                    Table #<?= $table->table_number ?> (Capacity: <?= $table->capacity ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <?php if ($validation->hasError('table_id')): ?>
                        <div class="text-danger small mt-1"><?= $validation->getError('table_id') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Customer Name -->
                <div class="mb-3">
                    <label for="customer_name" class="form-label">Your Name <span class="text-danger">*</span></label>
                    <input type="text" name="customer_name" id="customer_name" 
                           class="form-control <?= ($validation->hasError('customer_name')) ? 'is-invalid' : '' ?>" 
                           placeholder="Enter your name" 
                           value="<?= old('customer_name') ?>">
                    <?php if ($validation->hasError('customer_name')): ?>
                        <div class="text-danger small mt-1"><?= $validation->getError('customer_name') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Phone Number -->
                <div class="mb-3">
                    <label for="customer_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" name="customer_phone" id="customer_phone" 
                           class="form-control <?= ($validation->hasError('customer_phone')) ? 'is-invalid' : '' ?>" 
                           placeholder="Enter your phone number" 
                           value="<?= old('customer_phone') ?>">
                    <?php if ($validation->hasError('customer_phone')): ?>
                        <div class="text-danger small mt-1"><?= $validation->getError('customer_phone') ?></div>
                    <?php endif; ?>
                </div>

                <!-- Start Order Button -->
                <button type="submit" class="btn-start-order">
                    <i class="fas fa-sign-in-alt me-2"></i> Login & Start Order
                </button>
            </form>

            <!-- Logout Button -->
            <a href="/logout" class="btn-logout">
                <i class="fas fa-arrow-left me-2"></i> Logout
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>