<?php
require_once '../../../includes/init.php';
requireUser();

$pageTitle = 'Detail Surat Keluar';
$currentPage = 'surat-keluar';

$id = (int)($_GET['id'] ?? 0);
$user_id = currentUser()['id'];

if ($id === 0) {
    setFlash('error', 'ID tidak valid');
    redirect('pages/user/surat-keluar/index.php');
}

// Only show own data
$query = "SELECT * FROM surat_keluar WHERE id = ? AND user_id = ? LIMIT 1";
$result = executeQuery($query, [$id, $user_id], 'ii');

if (!$result['success'] || $result['result']->num_rows === 0) {
    setFlash('error', 'Data tidak ditemukan');
    redirect('pages/user/surat-keluar/index.php');
}

$data = $result['result']->fetch_assoc();

include '../../../layouts/header-user.php';
?>

<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold">Detail Surat Keluar</h6>
        <a href="index.php" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">No Surat</th>
                <td><?php echo escape($data['no_surat']); ?></td>
            </tr>
            <tr>
                <th>Penerima</th>
                <td><?php echo escape($data['penerima']); ?></td>
            </tr>
            <tr>
                <th>Tanggal Surat</th>
                <td><?php echo formatTanggalIndonesia($data['tanggal']); ?></td>
            </tr>
            <tr>
                <th>Perihal</th>
                <td><?php echo nl2br(escape($data['perihal'])); ?></td>
            </tr>
            <tr>
                <th>File Lampiran</th>
                <td>
                    <?php if (!empty($data['file'])): ?>
                        <a href="<?php echo UPLOAD_URL . $data['file']; ?>" target="_blank" class="btn btn-sm btn-info">
                            <i class="bi bi-file-earmark-pdf"></i> Lihat File
                        </a>
                    <?php else: ?>
                        <span class="text-muted">Tidak ada file</span>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>Tanggal Input</th>
                <td><?php echo formatTanggalIndonesia(date('Y-m-d', strtotime($data['created_at'])), true); ?></td>
            </tr>
        </table>
    </div>
</div>

<?php include '../../../layouts/footer-user.php'; ?>

