<?php
require_once 'includes/init.php';

// Redirect based on user role
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('pages/admin/dashboard.php');
    } else {
        redirect('pages/user/dashboard.php');
    }
} else {
    redirect('login.php');
}
?>

