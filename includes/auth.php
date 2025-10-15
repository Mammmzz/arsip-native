<?php
/**
 * Authentication Functions
 * E-arsip OSSMEKGATA 25
 */

/**
 * Start session
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_name(SESSION_NAME);
        session_start();
    }
}

/**
 * Login user
 */
function login($email, $password) {
    $query = "SELECT u.*, r.nama as role FROM users u 
              LEFT JOIN roles r ON u.role_id = r.id 
              WHERE u.email = ? LIMIT 1";
    
    $result = executeQuery($query, [$email], 's');
    
    if (!$result['success']) {
        return ['success' => false, 'message' => 'Database error'];
    }
    
    if ($result['result']->num_rows === 0) {
        return ['success' => false, 'message' => 'Email atau password salah'];
    }
    
    $user = $result['result']->fetch_assoc();
    
    if (!verifyPassword($password, $user['password'])) {
        return ['success' => false, 'message' => 'Email atau password salah'];
    }
    
    // Set session
    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'role_id' => $user['role_id']
    ];
    
    return ['success' => true, 'user' => $_SESSION['user']];
}

/**
 * Register user
 */
function register($name, $email, $password) {
    // Validate input
    if (!validateRequired($name) || !validateRequired($email) || !validateRequired($password)) {
        return ['success' => false, 'message' => 'Semua field harus diisi'];
    }
    
    if (!validateEmail($email)) {
        return ['success' => false, 'message' => 'Format email tidak valid'];
    }
    
    if (!validateMinLength($password, 6)) {
        return ['success' => false, 'message' => 'Password minimal 6 karakter'];
    }
    
    // Check if email already exists
    $checkQuery = "SELECT id FROM users WHERE email = ? LIMIT 1";
    $checkResult = executeQuery($checkQuery, [$email], 's');
    
    if ($checkResult['success'] && $checkResult['result']->num_rows > 0) {
        return ['success' => false, 'message' => 'Email sudah terdaftar'];
    }
    
    // Get User role ID (2)
    $roleQuery = "SELECT id FROM roles WHERE nama = 'User' LIMIT 1";
    $roleResult = executeQuery($roleQuery);
    
    if (!$roleResult['success'] || $roleResult['result']->num_rows === 0) {
        return ['success' => false, 'message' => 'Role tidak ditemukan'];
    }
    
    $role = $roleResult['result']->fetch_assoc();
    $roleId = $role['id'];
    
    // Hash password
    $hashedPassword = hashPassword($password);
    
    // Insert user
    $insertQuery = "INSERT INTO users (name, email, password, role_id, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, NOW(), NOW())";
    $insertResult = executeUpdate($insertQuery, [$name, $email, $hashedPassword, $roleId], 'sssi');
    
    if (!$insertResult['success']) {
        return ['success' => false, 'message' => 'Gagal mendaftar. Coba lagi.'];
    }
    
    return ['success' => true, 'message' => 'Registrasi berhasil! Silakan login.'];
}

/**
 * Logout user
 */
function logout() {
    $_SESSION = [];
    
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    session_destroy();
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlash('error', 'Silakan login terlebih dahulu');
        redirect('login.php');
    }
}

/**
 * Require admin
 */
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        setFlash('error', 'Akses ditolak. Anda tidak memiliki izin.');
        redirect('index.php');
    }
}

/**
 * Require user role
 */
function requireUser() {
    requireLogin();
    if (!isUser()) {
        setFlash('error', 'Akses ditolak. Anda tidak memiliki izin.');
        redirect('index.php');
    }
}

/**
 * Redirect if already logged in
 */
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        if (isAdmin()) {
            redirect('pages/admin/dashboard.php');
        } else {
            redirect('pages/user/dashboard.php');
        }
    }
}
?>

