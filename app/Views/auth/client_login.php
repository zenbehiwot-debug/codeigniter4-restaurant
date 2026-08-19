<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Client Login' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .login-container {
            width: 100%;
            max-width: 450px;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 45px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.6s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header .icon {
            font-size: 60px;
            margin-bottom: 15px;
            display: block;
        }
        .login-header h2 {
            color: #333;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .login-header p {
            color: #888;
            font-size: 14px;
        }
        .form-control {
            border-radius: 15px;
            padding: 14px 20px;
            border: 2px solid #e1e5ea;
            transition: all 0.3s ease;
            font-size: 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 15px;
            padding: 16px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 17px;
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .alert {
            border-radius: 12px;
            border: none;
            padding: 12px 16px;
        }
        .btn-signup-link {
            background: #f8f9fa;
            border: 2px solid #e1e5ea;
            border-radius: 15px;
            padding: 12px;
            color: #555;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }
        .btn-signup-link:hover {
            background: #e1e5ea;
            color: #333;
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
        }
        .password-toggle:hover { color: #333; }
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #ccc;
        }
        .divider hr {
            flex: 1;
            border: none;
            border-top: 1px solid #e1e5ea;
        }
        .divider span {
            padding: 0 15px;
            font-size: 14px;
            color: #999;
        }
        .demo-credentials {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            border: 1px dashed #dee2e6;
            text-align: center;
            font-size: 14px;
        }
        .demo-credentials .badge {
            font-size: 12px;
            margin-right: 5px;
        }
        .footer-text {
            text-align: center;
            margin-top: 20px;
            color: #888;
            font-size: 14px;
        }
        .footer-text a {
            color: #667eea;
            text-decoration: none;
        }
        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <span class="icon">🍽️</span>
                <h2>Client Login</h2>
                <p>Welcome back! Please login to order</p>
            </div>
            
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <form action="/client-authenticate" method="post">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="login" class="form-label">Username or Email</label>
                    <input type="text" class="form-control" id="login" name="login" 
                           placeholder="Enter your username or email" 
                           value="<?= old('login') ?>" 
                           autofocus required>
                </div>
                
                <div class="mb-3 position-relative">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" 
                           name="password" placeholder="Enter your password" required>
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </span>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In as Client
                </button>
            </form>
            
            <div class="divider">
                <hr>
                <span>New customer?</span>
                <hr>
            </div>
            
            <a href="/client-signup" class="btn-signup-link">
                <i class="fas fa-user-plus"></i> Create an Account
            </a>
            
            <div class="demo-credentials">
                <p class="mb-1"><strong>Demo Client Credentials:</strong></p>
                <span class="badge bg-primary">Client</span>
                <strong>client</strong> / <strong>6666</strong>
            </div>
            
            <div class="footer-text">
                <a href="/login">Staff / Admin Login</a>
                <span class="mx-2">|</span>
                <a href="/forgot-password">Forgot Password?</a>
            </div>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (password.type === 'password') {
                password.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                password.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>