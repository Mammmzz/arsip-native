<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Edit Surat Masuk';
$currentPage = 'surat-masuk';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    setFlash('error', 'ID tidak valid');
    redirect('pages/admin/surat-masuk/index.php');
}

// Get existing data
$query = "SELECT * FROM surat_masuk WHERE id = ? LIMIT 1";
$result = executeQuery($query, [$id], 'i');

if (!$result['success'] || $result['result']->num_rows === 0) {
    setFlash('error', 'Data tidak ditemukan');
    redirect('pages/admin/surat-masuk/index.php');
}

$data = $result['result']->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCSRF();
    
    $no_surat = clean($_POST['no_surat'] ?? '');
    $pengirim = clean($_POST['pengirim'] ?? '');
    $tanggal = clean($_POST['tanggal'] ?? '');
    $perihal = clean($_POST['perihal'] ?? '');
    
    // Validate
    if (empty($no_surat) || empty($pengirim) || empty($tanggal) || empty($perihal)) {
        setFlash('error', 'Semua field harus diisi');
    } else {
        // Handle file upload
        $filename = $data['file'];
        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            // Delete old file
            if (!empty($data['file'])) {
                deleteFile($data['file']);
            }
            
            $upload = uploadFile($_FILES['file'], 'surat_masuk');
            if ($upload['success']) {
                $filename = $upload['filename'];
            } else {
                setFlash('error', $upload['message']);
                redirect('edit.php?id=' . $id);
            }
        }
        
        // Update database
        $query = "UPDATE surat_masuk SET no_surat = ?, pengirim = ?, tanggal = ?, perihal = ?, file = ?, updated_at = NOW() WHERE id = ?";
        $result = executeUpdate($query, [$no_surat, $pengirim, $tanggal, $perihal, $filename, $id], 'sssssi');
        
        if ($result['success']) {
            setFlash('success', 'Surat masuk berhasil diupdate');
            redirect('pages/admin/surat-masuk/index.php');
        } else {
            setFlash('error', 'Gagal mengupdate surat masuk: ' . $result['error']);
        }
    }
}

include '../../../layouts/header-admin.php';
?>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold">Form Edit Surat Masuk</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <?php echo csrfField(); ?>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">No Surat <span class="text-danger">*</span></label>
                        <input type="text" name="no_surat" class="form-control" required value="<?php echo escape($data['no_surat']); ?>">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" required value="<?php echo $data['tanggal']; ?>">
                        <small class="text-muted">Format: <span id="previewTanggal"><?php echo formatTanggalIndonesia($data['tanggal']); ?></span></small>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Pengirim <span class="text-danger">*</span></label>
                <input type="text" name="pengirim" class="form-control" required value="<?php echo escape($data['pengirim']); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Perihal <span class="text-danger">*</span></label>
                <textarea name="perihal" class="form-control" rows="4" required><?php echo escape($data['perihal']); ?></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">File Lampiran</label>
                <?php if (!empty($data['file'])): ?>
                    <div class="mb-2">
                        <span class="badge bg-info">File saat ini:</span>
                        <a href="<?php echo UPLOAD_URL . $data['file']; ?>" target="_blank"><?php echo $data['file']; ?></a>
                    </div>
                <?php endif; ?>
                <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah file. Format: PDF, DOC, DOCX. Maksimal 10MB</small>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Preview tanggal Indonesia
document.getElementById('tanggal').addEventListener('change', function() {
    const date = new Date(this.value);
    if (!isNaN(date)) {
        const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const formatted = date.getDate() + ' ' + bulan[date.getMonth()] + ' ' + date.getFullYear();
        document.getElementById('previewTanggal').textContent = formatted;
    }
});
</script>

<?php include '../../../layouts/footer-admin.php'; ?>

