<?php
/**
 * Application Configuration
 * E-arsip OSSMEKGATA 25
 */

// Application Settings
define('APP_NAME', 'E-arsip OSSMEKGATA 25');
define('APP_DESC', 'Sistem arsip digital osis smk negeri 3 tuban');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/arsip-native');

// Path Settings
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads/surat/');
define('ASSETS_PATH', BASE_PATH . '/assets/');

// URL Settings
define('BASE_URL', APP_URL);
define('UPLOAD_URL', BASE_URL . '/uploads/surat/');
define('ASSETS_URL', BASE_URL . '/assets/');

// Session Settings
define('SESSION_NAME', 'EARSIP_SESSION');
define('SESSION_LIFETIME', 7200); // 2 hours

// Security Settings
define('CSRF_TOKEN_NAME', 'csrf_token');
define('CSRF_TOKEN_LIFETIME', 3600); // 1 hour

// File Upload Settings
define('MAX_FILE_SIZE', 10485760); // 10MB in bytes
define('ALLOWED_EXTENSIONS', ['pdf', 'docx', 'doc']);

// Date Settings
define('TIMEZONE', 'Asia/Jakarta');
date_default_timezone_set(TIMEZONE);

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

