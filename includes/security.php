<?php
/**
 * Security Functions
 * E-arsip OSSMEKGATA 25
 */

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_NAME . '_time'] = time();
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    if (empty($_SESSION[CSRF_TOKEN_NAME]) || empty($token)) {
        return false;
    }
    
    // Check token lifetime
    if (isset($_SESSION[CSRF_TOKEN_NAME . '_time'])) {
        if (time() - $_SESSION[CSRF_TOKEN_NAME . '_time'] > CSRF_TOKEN_LIFETIME) {
            unset($_SESSION[CSRF_TOKEN_NAME], $_SESSION[CSRF_TOKEN_NAME . '_time']);
            return false;
        }
    }
    
    return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * CSRF Token Input Field
 */
function csrfField() {
    $token = generateCSRFToken();
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . $token . '">';
}

/**
 * CSRF Token Input Field (alias with underscore)
 */
function csrf_field() {
    return csrfField();
}

/**
 * Check CSRF Token from POST
 */
function checkCSRF() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST[CSRF_TOKEN_NAME] ?? '';
        if (!verifyCSRFToken($token)) {
            die('CSRF token validation failed!');
        }
    }
}

/**
 * Verify CSRF from POST request (shorthand)
 */
function verifyCsrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST[CSRF_TOKEN_NAME] ?? '';
        if (!verifyCSRFToken($token)) {
            setFlash('error', 'Token keamanan tidak valid!');
            redirect('index.php');
        }
    }
}

/**
 * Hash Password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify Password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Sanitize input untuk SQL
 */
function escapeString($string) {
    $conn = getConnection();
    return $conn->real_escape_string($string);
}

/**
 * Prevent XSS
 */
function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate Email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Validate Required Field
 */
function validateRequired($value) {
    return !empty(trim($value));
}

/**
 * Validate Min Length
 */
function validateMinLength($value, $min) {
    return strlen($value) >= $min;
}

/**
 * Validate Max Length
 */
function validateMaxLength($value, $max) {
    return strlen($value) <= $max;
}

/**
 * Validate Date Format (YYYY-MM-DD)
 */
function validateDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

/**
 * Protect against SQL Injection with prepared statements
 */
function executeQuery($query, $params = [], $types = '') {
    $conn = getConnection();
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        return ['success' => false, 'error' => $conn->error];
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    
    if (!$result) {
        return ['success' => false, 'error' => $stmt->error];
    }
    
    $output = $stmt->get_result();
    $stmt->close();
    
    return ['success' => true, 'result' => $output];
}

/**
 * Execute Insert/Update/Delete Query
 */
function executeUpdate($query, $params = [], $types = '') {
    $conn = getConnection();
    $stmt = $conn->prepare($query);
    
    if ($stmt === false) {
        return ['success' => false, 'error' => $conn->error];
    }
    
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    
    if (!$result) {
        return ['success' => false, 'error' => $stmt->error];
    }
    
    $affected_rows = $stmt->affected_rows;
    $insert_id = $stmt->insert_id;
    $stmt->close();
    
    return ['success' => true, 'affected_rows' => $affected_rows, 'insert_id' => $insert_id];
}
?>

