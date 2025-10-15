<?php
require_once '../../../includes/init.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    setFlash('error', 'ID tidak valid');
    redirect('pages/admin/surat-masuk/index.php');
}

// Get data to delete file
$query = "SELECT file FROM surat_masuk WHERE id = ? LIMIT 1";
$result = executeQuery($query, [$id], 'i');

if ($result['success'] && $result['result']->num_rows > 0) {
    $data = $result['result']->fetch_assoc();
    
    // Delete from database
    $deleteQuery = "DELETE FROM surat_masuk WHERE id = ?";
    $deleteResult = executeUpdate($deleteQuery, [$id], 'i');
    
    if ($deleteResult['success']) {
        // Delete file if exists
        if (!empty($data['file'])) {
            deleteFile($data['file']);
        }
        setFlash('success', 'Surat masuk berhasil dihapus');
    } else {
        setFlash('error', 'Gagal menghapus surat masuk');
    }
} else {
    setFlash('error', 'Data tidak ditemukan');
}

redirect('pages/admin/surat-masuk/index.php');
?>

