<?php
require_once '../../../includes/init.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$currentUserId = currentUser()['id'];

if ($id === 0) {
    setFlash('error', 'ID tidak valid');
    redirect('pages/admin/users/index.php');
}

// Prevent deleting own account
if ($id === $currentUserId) {
    setFlash('error', 'Tidak bisa menghapus akun sendiri');
    redirect('pages/admin/users/index.php');
}

// Delete user
$deleteQuery = "DELETE FROM users WHERE id = ?";
$deleteResult = executeUpdate($deleteQuery, [$id], 'i');

if ($deleteResult['success']) {
    setFlash('success', 'User berhasil dihapus');
} else {
    setFlash('error', 'Gagal menghapus user');
}

redirect('pages/admin/users/index.php');
?>

