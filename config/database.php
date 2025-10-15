<?php
/**
 * Database Configuration
 * E-arsip OSSMEKGATA 25
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'arsip_native');
define('DB_CHARSET', 'utf8mb4');

// Create Connection
function getConnection() {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset(DB_CHARSET);
    }
    
    return $conn;
}

// Close Connection
function closeConnection() {
    $conn = getConnection();
    if ($conn) {
        $conn->close();
    }
}
?>

