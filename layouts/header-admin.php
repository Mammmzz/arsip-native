<?php
if (!defined('BASE_PATH')) {
    die('Direct access not allowed');
}
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Admin'; ?> - <?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }

        /* Sidebar "Gahar" Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 50%, #4e73df 100%);
            box-shadow: 4px 0 30px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.3s ease;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        .sidebar-brand {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
        }

        .brand-logos {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 15px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(255, 255, 255, 0.3);
            animation: logoPulse 3s ease-in-out infinite;
        }

        .brand-logo:nth-child(2) {
            animation-delay: 1.5s;
        }

        .brand-logo img {
            width: 35px;
            height: 35px;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
        }

        @keyframes logoPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); box-shadow: 0 0 20px rgba(255, 255, 255, 0.5); }
        }

        .sidebar-brand h1 {
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            line-height: 1.3;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            position: relative;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .menu-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.2), transparent);
            transition: width 0.4s ease;
        }

        .menu-link:hover::before,
        .menu-link.active::before {
            width: 100%;
        }

        .menu-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            padding-left: 30px;
        }

        .menu-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font-weight: 600;
            border-left: 4px solid #fff;
            box-shadow: inset 0 0 20px rgba(255, 255, 255, 0.1);
        }

        .menu-link i {
            font-size: 1.3rem;
            margin-right: 12px;
            min-width: 30px;
            text-align: center;
        }

        .menu-link.active i {
            animation: iconRotate 0.5s ease;
        }

        @keyframes iconRotate {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.2); }
            100% { transform: rotate(360deg) scale(1); }
        }

        .logout-link {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%) !important;
            color: white !important;
            margin: 20px 15px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .logout-link:hover {
            background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.6);
            padding-left: 25px !important;
        }

        .logout-link i {
            animation: none !important;
        }

        .logout-link:hover i {
            animation: iconRotate 0.5s ease !important;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 25px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #4e73df;
            margin: 0;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: #6c757d;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 20px;
            font-weight: 600;
            border: none;
        }

        .card-body {
            padding: 25px;
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(78, 115, 223, 0.4);
        }

        /* DataTables Custom Styles */
        .dataTables_wrapper {
            padding: 20px 0;
        }

        .dataTables_wrapper .dataTables_length {
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 8px 35px 8px 12px;
            margin: 0 8px;
            min-width: 70px;
            background-color: white;
            font-size: 0.95rem;
            font-weight: 500;
            color: #2d3748;
            cursor: pointer;
            transition: all 0.3s ease;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%234e73df' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 20px;
        }

        .dataTables_wrapper .dataTables_length select:hover {
            border-color: #4e73df;
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
        }

        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #4e73df;
            box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.15);
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 8px 15px;
            margin-left: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: #4e73df;
            box-shadow: 0 0 0 4px rgba(78, 115, 223, 0.15);
        }

        .table {
            margin-top: 15px;
        }

        .table thead th {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(78, 115, 223, 0.05);
            transform: scale(1.01);
        }

        .table .btn-group {
            display: flex;
            gap: 5px;
        }

        /* Alert Styles */
        .alert {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
            color: white;
        }

        /* Toast Notification */
        .toast-container {
            position: fixed !important;
            top: 20px !important;
            right: 20px !important;
            z-index: 999999 !important;
            pointer-events: none;
        }

        .toast {
            min-width: 300px;
            max-width: 500px;
            background: white !important;
            border-radius: 15px;
            padding: 20px 25px;
            margin-bottom: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3) !important;
            display: flex !important;
            align-items: center;
            gap: 15px;
            animation: slideInRight 0.4s ease-out;
            border-left: 5px solid;
            pointer-events: auto;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .toast.success {
            border-left-color: #1cc88a;
        }

        .toast.error {
            border-left-color: #e74a3b;
        }

        .toast.info {
            border-left-color: #36b9cc;
        }

        .toast-icon {
            font-size: 28px;
            flex-shrink: 0;
        }

        .toast.success .toast-icon {
            color: #1cc88a;
        }

        .toast.error .toast-icon {
            color: #e74a3b;
        }

        .toast.info .toast-icon {
            color: #36b9cc;
        }

        .toast-content {
            flex: 1;
        }

        .toast-message {
            margin: 0;
            color: #2d3748;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .toast-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #a0aec0;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .toast-close:hover {
            background: #f7fafc;
            color: #2d3748;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .toast.hiding {
            animation: slideOutRight 0.3s ease-in forwards;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                flex-direction: column;
                gap: 15px;
            }

            .toast-container {
                right: 10px;
                left: 10px;
                top: 10px;
            }

            .toast {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logos">
                <div class="brand-logo">
                    <img src="<?php echo url('assets/images/logo.png'); ?>" alt="Logo">
                </div>
                <div class="brand-logo">
                    <img src="<?php echo url('assets/images/osis.png'); ?>" alt="OSIS">
                </div>
            </div>
            <h1><?php echo APP_NAME; ?></h1>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-item">
                <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="menu-link <?php echo ($currentPage ?? '') == 'dashboard' ? 'active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            
            <div class="menu-item">
                <a href="<?php echo url('pages/admin/surat-masuk/index.php'); ?>" class="menu-link <?php echo ($currentPage ?? '') == 'surat-masuk' ? 'active' : ''; ?>">
                    <i class="bi bi-envelope-open"></i>
                    <span>Surat Masuk</span>
                </a>
            </div>
            
            <div class="menu-item">
                <a href="<?php echo url('pages/admin/surat-keluar/index.php'); ?>" class="menu-link <?php echo ($currentPage ?? '') == 'surat-keluar' ? 'active' : ''; ?>">
                    <i class="bi bi-envelope-paper"></i>
                    <span>Surat Keluar</span>
                </a>
            </div>
            
            <div class="menu-item">
                <a href="<?php echo url('pages/admin/users/index.php'); ?>" class="menu-link <?php echo ($currentPage ?? '') == 'users' ? 'active' : ''; ?>">
                    <i class="bi bi-people"></i>
                    <span>Manajemen User</span>
                </a>
            </div>
            
            <div class="menu-item">
                <a href="<?php echo url('pages/admin/laporan/index.php'); ?>" class="menu-link <?php echo ($currentPage ?? '') == 'laporan' ? 'active' : ''; ?>">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan</span>
                </a>
            </div>
            
            <div class="menu-item">
                <a href="<?php echo url('logout.php'); ?>" class="menu-link logout-link" onclick="return confirm('Yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <h1 class="topbar-title"><?php echo $pageTitle ?? 'Admin Panel'; ?></h1>
            <div class="topbar-user">
                <div class="user-avatar">
                    <?php echo strtoupper(substr($user['name'] ?? 'A', 0, 1)); ?>
                </div>
                <div class="user-info">
                    <div class="user-name"><?php echo escape($user['name'] ?? 'Admin'); ?></div>
                    <div class="user-role"><?php echo escape($user['role'] ?? 'Administrator'); ?></div>
                </div>
            </div>
        </div>

        <!-- Toast Container -->
        <div class="toast-container" id="toastContainer"></div>

        <?php
        // Store flash message for JavaScript
        $flash = getFlash();
        if ($flash):
        ?>
            <script>
                console.log('=== FLASH MESSAGE DETECTED ===');
                window.flashMessage = '<?php echo addslashes($flash['message']); ?>';
                window.flashType = '<?php echo $flash['type']; ?>';
                console.log('Message:', window.flashMessage, '| Type:', window.flashType);
            </script>
        <?php endif; ?>

        <!-- Page Content -->

