<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Tambah Surat Keluar';
$currentPage = 'surat-keluar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCSRF();
    
    $no_surat = clean($_POST['no_surat'] ?? '');
    $penerima = clean($_POST['penerima'] ?? '');
    $tanggal = clean($_POST['tanggal'] ?? '');
    $perihal = clean($_POST['perihal'] ?? '');
    $user_id = currentUser()['id'];
    
    if (empty($no_surat) || empty($penerima) || empty($tanggal) || empty($perihal)) {
        setFlash('error', 'Semua field harus diisi');
    } else {
        $filename = null;
        if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = uploadFile($_FILES['file'], 'surat_keluar');
            if ($upload['success']) {
                $filename = $upload['filename'];
            } else {
                setFlash('error', $upload['message']);
                redirect('create.php');
            }
        }
        
        $query = "INSERT INTO surat_keluar (no_surat, penerima, tanggal, perihal, file, user_id, created_at, updated_at) 
                  VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";
        $result = executeUpdate($query, [$no_surat, $penerima, $tanggal, $perihal, $filename, $user_id], 'sssssi');
        
        if ($result['success']) {
            setFlash('success', 'Surat keluar berhasil ditambahkan');
            redirect('pages/admin/surat-keluar/index.php');
        } else {
            setFlash('error', 'Gagal menambahkan surat keluar: ' . $result['error']);
        }
    }
}

include '../../../layouts/header-admin.php';
?>

<div class="card shadow mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold">Form Tambah Surat Keluar</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <?php echo csrfField(); ?>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">No Surat <span class="text-danger">*</span></label>
                        <input type="text" name="no_surat" class="form-control" required placeholder="Contoh: SK/001/2025">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                        <small class="text-muted">Format: <span id="previewTanggal">-</span></small>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Penerima <span class="text-danger">*</span></label>
                <input type="text" name="penerima" class="form-control" required placeholder="Nama penerima surat">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Perihal <span class="text-danger">*</span></label>
                <textarea name="perihal" class="form-control" rows="4" required placeholder="Isi perihal surat"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label">File Lampiran (Opsional)</label>
                <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
                <small class="text-muted">Format: PDF, DOC, DOCX. Maksimal 10MB</small>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="index.php" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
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

