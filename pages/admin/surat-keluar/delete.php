<?php
require_once '../../../includes/init.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    setFlash('error', 'ID tidak valid');
    redirect('pages/admin/surat-keluar/index.php');
}

$query = "SELECT file FROM surat_keluar WHERE id = ? LIMIT 1";
$result = executeQuery($query, [$id], 'i');

if ($result['success'] && $result['result']->num_rows > 0) {
    $data = $result['result']->fetch_assoc();
    
    $deleteQuery = "DELETE FROM surat_keluar WHERE id = ?";
    $deleteResult = executeUpdate($deleteQuery, [$id], 'i');
    
    if ($deleteResult['success']) {
        if (!empty($data['file'])) {
            deleteFile($data['file']);
        }
        setFlash('success', 'Surat keluar berhasil dihapus');
    } else {
        setFlash('error', 'Gagal menghapus surat keluar');
    }
} else {
    setFlash('error', 'Data tidak ditemukan');
}

redirect('pages/admin/surat-keluar/index.php');
?>

