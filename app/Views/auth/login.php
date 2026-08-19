<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ---------------- GLOBAL & BACKGROUND ---------------- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            animation: bgFade 1.5s ease-in-out;
        }

        @keyframes bgFade {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        /* ---------------- LOGIN CONTAINER ---------------- */
        .login-container { 
            width: 100%; 
            max-width: 450px; 
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(60px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        /* ---------------- PREMIUM GLASS CARD ---------------- */
        .login-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 50px 40px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .login-card:hover {
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.6);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* ---------------- GLOWING PULSING ICON ---------------- */
        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header .icon {
            font-size: 70px;
            display: block;
            margin-bottom: 10px;
            filter: drop-shadow(0 0 15px rgba(255, 215, 0, 0.3));
            animation: pulseGlow 2.5s infinite ease-in-out;
        }

        @keyframes pulseGlow {
            0% { transform: scale(1); filter: drop-shadow(0 0 10px rgba(255, 215, 0, 0.3)); }
            50% { transform: scale(1.1); filter: drop-shadow(0 0 30px rgba(255, 215, 0, 0.7)); }
            100% { transform: scale(1); filter: drop-shadow(0 0 10px rgba(255, 215, 0, 0.3)); }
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
        .form-control {
            border-radius: 15px;
            padding: 14px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            transition: all 0.4s ease;
            font-size: 15px;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.5); }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #4facfe;
            box-shadow: 0 0 20px rgba(79, 172, 254, 0.3);
            color: white;
            transform: scale(1.02);
        }

        /* ---------------- GLOWING LOGIN BUTTON ---------------- */
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 50px;
            padding: 16px;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: all 0.4s ease;
            font-size: 18px;
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
            margin-top: 10px;
        }
        .btn-login:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 0 40px rgba(102, 126, 234, 0.6);
            color: white;
        }
        .btn-login:active { transform: scale(0.98); }

        /* ---------------- ANIMATED ALERTS ---------------- */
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

        /* ---------------- SIGNUP BUTTON (Glass) ---------------- */
        .btn-signup {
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
            margin-top: 10px;
        }
        .btn-signup:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
            color: white;
            box-shadow: 0 10px 30px rgba(255,255,255,0.1);
        }

        /* ---------------- PASSWORD TOGGLE ---------------- */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: rgba(255,255,255,0.6);
            transition: 0.3s;
        }
        .password-toggle:hover { color: white; }

        /* ---------------- DIVIDER & FOOTER ---------------- */
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: rgba(255,255,255,0.4);
        }
        .divider hr { flex: 1; border: none; border-top: 1px solid rgba(255,255,255,0.2); }
        .divider span { padding: 0 15px; font-size: 14px; }

        .footer-links { text-align: center; margin-top: 20px; font-size: 14px; }
        .footer-links a { color: #4facfe; text-decoration: none; transition: 0.3s; }
        .footer-links a:hover { color: #00f2fe; text-shadow: 0 0 15px rgba(79, 172, 254, 0.5); }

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
                <span class="icon">🍽️</span>
                <h2>Restaurant Management</h2>
                <p>Please login to your account</p>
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
            
            <form action="/authenticate" method="post">
                <?= csrf_field() ?>
                
                <div class="mb-3">
                    <label for="login" class="form-label">Email Address</label>
                    <input type="text" class="form-control" id="login" name="login" 
                           placeholder="Enter your email" 
                           value="<?= old('login') ?>" autofocus required>
                </div>
                
                <div class="mb-3 position-relative">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" 
                           name="password" placeholder="Enter password" required>
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </span>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div class="divider">
                <hr>
                <span>New Customer?</span>
                <hr>
            </div>
            
            <a href="/client-signup" class="btn-signup">
                <i class="fas fa-user-plus"></i> Create Client Account
            </a>
            
            <!-- Demo credentials removed -->
            
            <div class="footer-links">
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