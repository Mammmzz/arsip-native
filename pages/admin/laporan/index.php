<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Laporan';
$currentPage = 'laporan';

$conn = getConnection();

// Get filter parameters
$jenisSurat = $_GET['jenis_surat'] ?? 'semua';
$tanggalMulai = $_GET['tanggal_mulai'] ?? '';
$tanggalSelesai = $_GET['tanggal_selesai'] ?? '';

$suratMasuk = [];
$suratKeluar = [];

if ($tanggalMulai && $tanggalSelesai) {
    // Fetch Surat Masuk
    if ($jenisSurat === 'masuk' || $jenisSurat === 'semua') {
        $querySM = "SELECT sm.*, u.name as user_name 
                    FROM surat_masuk sm 
                    LEFT JOIN users u ON sm.user_id = u.id 
                    WHERE sm.tanggal BETWEEN ? AND ? 
                    ORDER BY sm.tanggal DESC";
        $stmt = $conn->prepare($querySM);
        $stmt->bind_param('ss', $tanggalMulai, $tanggalSelesai);
        $stmt->execute();
        $resultSM = $stmt->get_result();
        while ($row = $resultSM->fetch_assoc()) {
            $suratMasuk[] = $row;
        }
    }

    // Fetch Surat Keluar
    if ($jenisSurat === 'keluar' || $jenisSurat === 'semua') {
        $querySK = "SELECT sk.*, u.name as user_name 
                    FROM surat_keluar sk 
                    LEFT JOIN users u ON sk.user_id = u.id 
                    WHERE sk.tanggal BETWEEN ? AND ? 
                    ORDER BY sk.tanggal DESC";
        $stmt = $conn->prepare($querySK);
        $stmt->bind_param('ss', $tanggalMulai, $tanggalSelesai);
        $stmt->execute();
        $resultSK = $stmt->get_result();
        while ($row = $resultSK->fetch_assoc()) {
            $suratKeluar[] = $row;
        }
    }
}

include '../../../layouts/header-admin.php';
?>

<!-- Filter Card -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Laporan</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="jenis_surat" class="form-label">Jenis Surat</label>
                        <select class="form-select" id="jenis_surat" name="jenis_surat">
                            <option value="semua" <?php echo $jenisSurat === 'semua' ? 'selected' : ''; ?>>Semua</option>
                            <option value="masuk" <?php echo $jenisSurat === 'masuk' ? 'selected' : ''; ?>>Surat Masuk</option>
                            <option value="keluar" <?php echo $jenisSurat === 'keluar' ? 'selected' : ''; ?>>Surat Keluar</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?php echo escape($tanggalMulai); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?php echo escape($tanggalSelesai); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i>Tampilkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if ($tanggalMulai && $tanggalSelesai): ?>
<!-- Results Card -->
<div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-table me-2"></i>Hasil Laporan</h5>
        <form method="POST" action="export-pdf.php" class="d-inline">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="jenis_surat" value="<?php echo escape($jenisSurat); ?>">
            <input type="hidden" name="tanggal_mulai" value="<?php echo escape($tanggalMulai); ?>">
            <input type="hidden" name="tanggal_selesai" value="<?php echo escape($tanggalSelesai); ?>">
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-file-pdf me-1"></i>Export PDF
            </button>
        </form>
    </div>
    <div class="card-body">
        <?php if (($jenisSurat === 'masuk' || $jenisSurat === 'semua') && count($suratMasuk) > 0): ?>
        <h6 class="text-primary mb-3">
            <i class="bi bi-envelope-arrow-down me-2"></i>
            Surat Masuk (<?php echo count($suratMasuk); ?>)
        </h6>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Surat</th>
                        <th>Pengirim</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Dibuat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suratMasuk as $index => $surat): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo escape($surat['no_surat']); ?></td>
                        <td><?php echo escape($surat['pengirim']); ?></td>
                        <td><?php echo formatTanggalIndonesia($surat['tanggal']); ?></td>
                        <td><?php echo escape($surat['perihal']); ?></td>
                        <td><?php echo escape($surat['user_name']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if (($jenisSurat === 'keluar' || $jenisSurat === 'semua') && count($suratKeluar) > 0): ?>
        <h6 class="text-success mb-3">
            <i class="bi bi-envelope-arrow-up me-2"></i>
            Surat Keluar (<?php echo count($suratKeluar); ?>)
        </h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm table-striped">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>No. Surat</th>
                        <th>Penerima</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Dibuat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($suratKeluar as $index => $surat): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo escape($surat['no_surat']); ?></td>
                        <td><?php echo escape($surat['penerima']); ?></td>
                        <td><?php echo formatTanggalIndonesia($surat['tanggal']); ?></td>
                        <td><?php echo escape($surat['perihal']); ?></td>
                        <td><?php echo escape($surat['user_name']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if (count($suratMasuk) === 0 && count($suratKeluar) === 0): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            <p class="mb-0">Tidak ada data surat pada periode yang dipilih</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php else: ?>
<div class="alert alert-info mt-3">
    <i class="bi bi-info-circle me-2"></i>
    Silakan pilih tanggal mulai dan selesai untuk menampilkan laporan.
</div>
<?php endif; ?>

<?php include '../../../layouts/footer-admin.php'; ?>
