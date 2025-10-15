<?php
/**
 * Helper Functions
 * E-arsip OSSMEKGATA 25
 */

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: " . BASE_URL . "/" . ltrim($url, '/'));
    exit();
}

/**
 * Display alert message
 */
function setFlash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlash() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'info';
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_type'], $_SESSION['flash_message']);
        return ['type' => $type, 'message' => $message];
    }
    return null;
}

/**
 * Format tanggal Indonesia
 */
function formatTanggalIndonesia($tanggal, $denganHari = false) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $hari = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
    ];
    
    $timestamp = strtotime($tanggal);
    $tgl = date('d', $timestamp);
    $bln = $bulan[(int)date('m', $timestamp)];
    $thn = date('Y', $timestamp);
    
    if ($denganHari) {
        $hr = $hari[date('l', $timestamp)];
        return "$hr, $tgl $bln $thn";
    }
    
    return "$tgl $bln $thn";
}

/**
 * Format file size
 */
function formatFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= pow(1024, $pow);
    return round($bytes, 2) . ' ' . $units[$pow];
}

/**
 * Validate file upload
 */
function validateFileUpload($file) {
    $errors = [];
    
    // Check if file is uploaded
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['error' => false, 'message' => 'No file uploaded'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['error' => true, 'message' => 'Upload error occurred'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['error' => true, 'message' => 'File terlalu besar. Maksimal ' . formatFileSize(MAX_FILE_SIZE)];
    }
    
    // Check file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['error' => true, 'message' => 'Tipe file tidak diizinkan. Hanya: ' . implode(', ', ALLOWED_EXTENSIONS)];
    }
    
    return ['error' => false, 'ext' => $ext];
}

/**
 * Upload file
 */
function uploadFile($file, $prefix = 'file') {
    $validation = validateFileUpload($file);
    
    if ($validation['error']) {
        return ['success' => false, 'message' => $validation['message']];
    }
    
    if (!isset($validation['ext'])) {
        return ['success' => true, 'filename' => null]; // No file uploaded
    }
    
    $ext = $validation['ext'];
    $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $ext;
    $destination = UPLOAD_PATH . $filename;
    
    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0777, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Gagal mengupload file'];
}

/**
 * Delete file
 */
function deleteFile($filename) {
    if (!empty($filename)) {
        $filepath = UPLOAD_PATH . $filename;
        if (file_exists($filepath)) {
            unlink($filepath);
        }
    }
}

/**
 * Clean input
 */
function clean($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Get current user
 */
function currentUser() {
    return $_SESSION['user'] ?? null;
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user']);
}

/**
 * Check if user is admin
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['user']['role'] === 'Admin';
}

/**
 * Check if user is regular user
 */
function isUser() {
    return isLoggedIn() && $_SESSION['user']['role'] === 'User';
}

/**
 * Get base URL
 */
function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Get asset URL
 */
function asset($path = '') {
    return ASSETS_URL . ltrim($path, '/');
}

/**
 * Generate unique number for surat
 */
function generateNoSurat($prefix = 'SRT') {
    return $prefix . '/' . date('Y') . '/' . date('m') . '/' . uniqid();
}

/**
 * Get asset path with BASE_URL
 */
function get_asset_path($path) {
    return BASE_URL . '/assets/' . ltrim($path, '/');
}
?>

