<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Detail Surat Masuk';
$currentPage = 'surat-masuk';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    setFlash('error', 'ID tidak valid');
    redirect('pages/admin/surat-masuk/index.php');
}

// Get data
$query = "SELECT sm.*, u.name as user_name 
          FROM surat_masuk sm 
          LEFT JOIN users u ON sm.user_id = u.id 
          WHERE sm.id = ? LIMIT 1";
$result = executeQuery($query, [$id], 'i');

if (!$result['success'] || $result['result']->num_rows === 0) {
    setFlash('error', 'Data tidak ditemukan');
    redirect('pages/admin/surat-masuk/index.php');
}

$data = $result['result']->fetch_assoc();

include '../../../layouts/header-admin.php';
?>

<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold">Detail Surat Masuk</h6>
        <div>
            <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="index.php" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">No Surat</th>
                <td><?php echo escape($data['no_surat']); ?></td>
            </tr>
            <tr>
                <th>Pengirim</th>
                <td><?php echo escape($data['pengirim']); ?></td>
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
                <th>Diinput Oleh</th>
                <td><?php echo escape($data['user_name']); ?></td>
            </tr>
            <tr>
                <th>Tanggal Input</th>
                <td><?php echo formatTanggalIndonesia(date('Y-m-d', strtotime($data['created_at'])), true); ?></td>
            </tr>
        </table>
    </div>
</div>

<?php include '../../../layouts/footer-admin.php'; ?>

