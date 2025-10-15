<?php
require_once 'includes/init.php';
redirectIfLoggedIn();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCSRF();
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $result = login($email, $password);
    
    if ($result['success']) {
        if ($result['user']['role'] === 'Admin') {
            redirect('pages/admin/dashboard.php');
        } else {
            redirect('pages/user/dashboard.php');
        }
    } else {
        setFlash('error', $result['message']);
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        
        /* Animated Background */
        .login-page {
            position: relative;
            width: 100%;
            min-height: 100vh;
            background: linear-gradient(-45deg, #1e3c72, #2a5298, #4e73df, #667eea);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            overflow-y: auto;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        /* Floating Circles Background */
        .circles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .circles li {
            position: absolute;
            display: block;
            list-style: none;
            width: 20px;
            height: 20px;
            background: rgba(255, 255, 255, 0.15);
            animation: animate 25s linear infinite;
            bottom: -150px;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }
        
        .circles li:nth-child(1) { left: 25%; width: 80px; height: 80px; animation-delay: 0s; }
        .circles li:nth-child(2) { left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 12s; }
        .circles li:nth-child(3) { left: 70%; width: 20px; height: 20px; animation-delay: 4s; }
        .circles li:nth-child(4) { left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s; }
        .circles li:nth-child(5) { left: 65%; width: 20px; height: 20px; animation-delay: 0s; }
        .circles li:nth-child(6) { left: 75%; width: 110px; height: 110px; animation-delay: 3s; }
        .circles li:nth-child(7) { left: 35%; width: 150px; height: 150px; animation-delay: 7s; }
        .circles li:nth-child(8) { left: 50%; width: 25px; height: 25px; animation-delay: 15s; animation-duration: 45s; }
        .circles li:nth-child(9) { left: 20%; width: 15px; height: 15px; animation-delay: 2s; animation-duration: 35s; }
        .circles li:nth-child(10) { left: 85%; width: 150px; height: 150px; animation-delay: 0s; animation-duration: 11s; }
        
        @keyframes animate {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-1000px) rotate(720deg);
                opacity: 0;
            }
        }
        
        /* Main Container */
        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1000px;
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.98);
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 30px 100px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            animation: slideUp 0.8s ease;
        }
        
        .login-content {
            display: flex;
            flex: 1;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Left Side - Illustration */
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .logo-section {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
            z-index: 2;
        }
        
        .logo-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .logo-icon {
            width: 90px;
            height: 90px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            animation: pulse 3s ease-in-out infinite;
            border: 3px solid rgba(255, 255, 255, 0.2);
        }
        
        .logo-icon:nth-child(2) {
            animation-delay: 1.5s;
        }
        
        .logo-icon img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4), 0 0 30px rgba(255, 255, 255, 0.4);
            }
        }
        
        .logo-section h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 12px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            line-height: 1.3;
        }
        
        .logo-section p {
            font-size: 1rem;
            opacity: 0.95;
            font-weight: 400;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.2);
        }
        
        /* Features */
        .features {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
            position: relative;
            z-index: 2;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 20px 25px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.3s ease;
            animation: fadeInLeft 0.6s ease-out forwards;
            opacity: 0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .feature-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(10px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
        }
        
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .feature-item i {
            font-size: 28px;
            color: #fff;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        
        .feature-item span {
            font-size: 1rem;
            font-weight: 500;
            color: #fff;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }
        
        /* Right Side - Form */
        .login-right {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .form-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: #718096;
            font-size: 1rem;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #4a5568;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i.bi-envelope,
        .input-wrapper i.bi-lock {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            transition: all 0.3s ease;
            pointer-events: none;
        }
        
        .form-control {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f7fafc;
            color: #2d3748;
            font-family: 'Poppins', sans-serif;
        }
        
        .password-wrapper .form-control {
            padding-right: 50px;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #4e73df;
            background: white;
            box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.1);
        }
        
        .form-control:focus + i.bi-envelope,
        .form-control:focus + i.bi-lock {
            color: #4e73df;
            transform: translateY(-50%) scale(1.1);
        }
        
        /* Password Toggle */
        .password-wrapper {
            position: relative;
        }
        
        .password-toggle {
            position: absolute !important;
            right: 18px !important;
            left: auto !important;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            z-index: 10;
            padding: 5px;
            border-radius: 5px;
            pointer-events: auto;
        }
        
        .password-toggle:hover {
            color: #4e73df;
            background: rgba(78, 115, 223, 0.1);
            transform: translateY(-50%) scale(1.05);
        }
        
        /* Options Row */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .remember-check {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        
        .remember-check input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            cursor: pointer;
            accent-color: #4e73df;
        }
        
        .remember-check label {
            color: #4a5568;
            font-size: 0.9rem;
            cursor: pointer;
            user-select: none;
            margin: 0;
        }
        
        .forgot-password {
            color: #4e73df;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #224abe;
            text-decoration: underline;
        }
        
        /* Submit Button */
        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(78, 115, 223, 0.4);
            position: relative;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(78, 115, 223, 0.5);
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-login:active {
            transform: translateY(-1px);
        }
        
        /* Divider */
        .divider {
            text-align: center;
            margin: 35px 0;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(to right, transparent, #e2e8f0, transparent);
        }
        
        .divider span {
            background: white;
            padding: 0 20px;
            position: relative;
            z-index: 1;
            color: #a0aec0;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        /* Register Link */
        .register-link {
            text-align: center;
        }
        
        .register-link p {
            color: #4a5568;
            font-size: 0.95rem;
        }
        
        .register-link a {
            color: #4e73df;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .register-link a:hover {
            color: #224abe;
            text-decoration: underline;
        }
        
        /* Footer */
        .auth-footer {
            position: relative;
            margin-top: 0;
            padding: 25px 20px;
            text-align: center;
            background: linear-gradient(135deg, rgba(78, 115, 223, 0.15), rgba(34, 74, 190, 0.15));
            border-top: 2px solid rgba(78, 115, 223, 0.2);
            font-size: 0.85rem;
            width: 100%;
            border-radius: 0 0 30px 30px;
        }
        
        .auth-footer p {
            margin: 0;
            font-weight: 600;
            color: #4e73df;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .auth-footer i {
            color: #ff6b6b;
            animation: heartbeat 1.5s ease-in-out infinite;
            filter: drop-shadow(0 2px 4px rgba(255, 107, 107, 0.3));
        }
        
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            25% { transform: scale(1.2); }
            50% { transform: scale(1); }
        }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .modal-overlay.active {
            display: flex;
        }
        
        .modal-content {
            background: white;
            padding: 50px;
            border-radius: 25px;
            text-align: center;
            max-width: 450px;
            animation: modalSlideUp 0.4s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }
        
        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .modal-icon {
            font-size: 4rem;
            color: #4e73df;
            margin-bottom: 20px;
        }
        
        .modal-content h3 {
            font-size: 1.8rem;
            color: #2d3748;
            margin-bottom: 15px;
        }
        
        .modal-content p {
            color: #718096;
            font-size: 1rem;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        
        .btn-close-modal {
            padding: 14px 40px;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(78, 115, 223, 0.3);
        }
        
        .btn-close-modal:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(78, 115, 223, 0.5);
        }
        
        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: none;
            font-size: 0.95rem;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fc8181 0%, #e53e3e 100%);
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-content {
                flex-direction: column;
            }
            
            .login-left, .login-right {
                padding: 40px 30px;
            }
            
            .logo-section h1 {
                font-size: 1.5rem;
            }
            
            .logo-icon {
                width: 70px;
                height: 70px;
            }
            
            .logo-icon img {
                width: 45px;
                height: 45px;
            }
            
            .feature-item {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-page">
        <!-- Animated Background Circles -->
        <ul class="circles">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
        
        <!-- Login Container -->
        <div class="login-container">
            <div class="login-content">
                <!-- Left Side -->
                <div class="login-left">
                    <div class="logo-section">
                        <div class="logo-icons">
                            <div class="logo-icon">
                                <img src="<?php echo asset('images/logo.png'); ?>" alt="SMK Negeri 3 Tuban">
                            </div>
                            <div class="logo-icon">
                                <img src="<?php echo asset('images/osis.png'); ?>" alt="OSIS">
                            </div>
                        </div>
                        <h1>E-arsip OSSMEKGATA 25</h1>
                        <p>Sistem arsip digital osis smk negeri 3 tuban</p>
                    </div>
                    
                    <div class="features">
                        <div class="feature-item" style="animation-delay: 0.2s;">
                            <i class="bi bi-shield-check"></i>
                            <span>Keamanan Data Terjamin</span>
                        </div>
                        <div class="feature-item" style="animation-delay: 0.4s;">
                            <i class="bi bi-lightning-charge"></i>
                            <span>Akses Cepat & Mudah</span>
                        </div>
                        <div class="feature-item" style="animation-delay: 0.6s;">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Laporan Terintegrasi</span>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side -->
                <div class="login-right">
                    <div class="form-header">
                        <h2>Selamat Datang!</h2>
                        <p>Silakan masuk untuk melanjutkan ke dashboard</p>
                    </div>
                    
                    <?php if ($flash): ?>
                        <div class="alert alert-<?php echo $flash['type']; ?>">
                            <?php echo $flash['message']; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" autocomplete="off">
                        <?php echo csrfField(); ?>
                        
                        <!-- Email Input -->
                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <div class="input-wrapper">
                                <input 
                                    id="email" 
                                    type="email" 
                                    class="form-control" 
                                    name="email" 
                                    required 
                                    autofocus
                                    autocomplete="off"
                                >
                                <i class="bi bi-envelope"></i>
                            </div>
                        </div>
                        
                        <!-- Password Input -->
                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="input-wrapper password-wrapper">
                                <input 
                                    id="password" 
                                    type="password" 
                                    class="form-control" 
                                    name="password" 
                                    required
                                    autocomplete="off"
                                >
                                <i class="bi bi-lock"></i>
                                <i class="bi bi-eye password-toggle" id="togglePassword" onclick="togglePasswordVisibility('password', 'togglePassword')"></i>
                            </div>
                        </div>
                        
                        <!-- Options -->
                        <div class="form-options">
                            <div class="remember-check">
                                <input type="checkbox" name="remember" id="remember">
                                <label for="remember">Ingat Saya</label>
                            </div>
                            <a href="#" class="forgot-password" onclick="showComingSoon(event)">
                                Lupa Password?
                            </a>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn-login">
                            Masuk
                        </button>
                        
                        <!-- Register Link -->
                        <div class="divider">
                            <span>atau</span>
                        </div>
                        
                        <div class="register-link">
                            <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="auth-footer">
                <p>© 2025 OSSMEKGATA 25 - Dibuat dengan <i class="bi bi-heart-fill"></i> untuk OSIS SMK Negeri 3 Tuban</p>
            </div>
        </div>
    </div>
    
    <!-- Coming Soon Modal -->
    <div class="modal-overlay" id="comingSoonModal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <h3>Fitur Segera Hadir!</h3>
            <p>Fitur reset password sedang dalam pengembangan dan akan segera tersedia untuk Anda.</p>
            <button class="btn-close-modal" onclick="closeModal()">
                Mengerti
            </button>
        </div>
    </div>
    
    <script>
        // Toggle Password Visibility
        function togglePasswordVisibility(inputId, toggleId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(toggleId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
        
        // Show Coming Soon Modal
        function showComingSoon(event) {
            event.preventDefault();
            document.getElementById('comingSoonModal').classList.add('active');
        }
        
        // Close Modal
        function closeModal() {
            document.getElementById('comingSoonModal').classList.remove('active');
        }
        
        // Close modal when clicking outside
        document.getElementById('comingSoonModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
