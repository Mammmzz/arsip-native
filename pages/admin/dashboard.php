<?php
require_once '../../includes/init.php';
requireAdmin();

$pageTitle = 'Dashboard Admin';
$currentPage = 'dashboard';

// Get statistics
$conn = getConnection();

// Total surat masuk
$result = $conn->query("SELECT COUNT(*) as total FROM surat_masuk");
$totalSuratMasuk = $result->fetch_assoc()['total'];

// Total surat keluar
$result = $conn->query("SELECT COUNT(*) as total FROM surat_keluar");
$totalSuratKeluar = $result->fetch_assoc()['total'];

// Total users
$result = $conn->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $result->fetch_assoc()['total'];

// Recent surat masuk
$querySuratMasuk = "SELECT sm.*, u.name as user_name 
                    FROM surat_masuk sm 
                    LEFT JOIN users u ON sm.user_id = u.id 
                    ORDER BY sm.created_at DESC LIMIT 5";
$recentSuratMasuk = $conn->query($querySuratMasuk);

// Recent surat keluar
$querySuratKeluar = "SELECT sk.*, u.name as user_name 
                     FROM surat_keluar sk 
                     LEFT JOIN users u ON sk.user_id = u.id 
                     ORDER BY sk.created_at DESC LIMIT 5";
$recentSuratKeluar = $conn->query($querySuratKeluar);

// Data untuk chart - 6 bulan terakhir
$chartLabels = [];
$chartSuratMasuk = [];
$chartSuratKeluar = [];

for ($i = 5; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i months"));
    $month = date('n', strtotime($date));
    $year = date('Y', strtotime($date));
    
    // Label bulan dalam bahasa Indonesia
    $bulanIndo = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'];
    $chartLabels[] = $bulanIndo[$month];
    
    // Hitung surat masuk per bulan
    $querySM = "SELECT COUNT(*) as total FROM surat_masuk WHERE MONTH(tanggal) = $month AND YEAR(tanggal) = $year";
    $resultSM = $conn->query($querySM);
    $chartSuratMasuk[] = $resultSM->fetch_assoc()['total'];
    
    // Hitung surat keluar per bulan
    $querySK = "SELECT COUNT(*) as total FROM surat_keluar WHERE MONTH(tanggal) = $month AND YEAR(tanggal) = $year";
    $resultSK = $conn->query($querySK);
    $chartSuratKeluar[] = $resultSK->fetch_assoc()['total'];
}

include '../../layouts/header-admin.php';
?>

<div class="row">
    <!-- Stat Card 1 -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2" style="border-left: 4px solid #4e73df;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Surat Masuk
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalSuratMasuk; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-envelope-open" style="font-size: 2rem; color: #4e73df;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2" style="border-left: 4px solid #1cc88a;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Surat Keluar
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalSuratKeluar; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-envelope-paper" style="font-size: 2rem; color: #1cc88a;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2" style="border-left: 4px solid #36b9cc;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Users
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalUsers; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="bi bi-people" style="font-size: 2rem; color: #36b9cc;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Grafik Surat (2025)</h6>
            </div>
            <div class="card-body">
                <canvas id="myChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Distribusi Surat</h6>
            </div>
            <div class="card-body">
                <canvas id="pieChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Data Tables -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Surat Masuk Terbaru</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No Surat</th>
                                <th>Pengirim</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recentSuratMasuk->num_rows > 0): ?>
                                <?php while ($row = $recentSuratMasuk->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo escape($row['no_surat']); ?></td>
                                        <td><?php echo escape($row['pengirim']); ?></td>
                                        <td><?php echo formatTanggalIndonesia($row['tanggal']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold">Surat Keluar Terbaru</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No Surat</th>
                                <th>Penerima</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recentSuratKeluar->num_rows > 0): ?>
                                <?php while ($row = $recentSuratKeluar->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo escape($row['no_surat']); ?></td>
                                        <td><?php echo escape($row['penerima']); ?></td>
                                        <td><?php echo formatTanggalIndonesia($row['tanggal']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada data</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Bar Chart - Data dari Database
const ctx = document.getElementById('myChart').getContext('2d');
const myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($chartLabels); ?>,
        datasets: [{
            label: 'Surat Masuk',
            data: <?php echo json_encode($chartSuratMasuk); ?>,
            backgroundColor: 'rgba(78, 115, 223, 0.8)',
            borderColor: 'rgba(78, 115, 223, 1)',
            borderWidth: 1
        }, {
            label: 'Surat Keluar',
            data: <?php echo json_encode($chartSuratKeluar); ?>,
            backgroundColor: 'rgba(28, 200, 138, 0.8)',
            borderColor: 'rgba(28, 200, 138, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Pie Chart
const ctx2 = document.getElementById('pieChart').getContext('2d');
const pieChart = new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: ['Surat Masuk', 'Surat Keluar'],
        datasets: [{
            data: [<?php echo $totalSuratMasuk; ?>, <?php echo $totalSuratKeluar; ?>],
            backgroundColor: [
                'rgba(78, 115, 223, 0.8)',
                'rgba(28, 200, 138, 0.8)'
            ],
            borderColor: [
                'rgba(78, 115, 223, 1)',
                'rgba(28, 200, 138, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true
    }
});
</script>

<?php include '../../layouts/footer-admin.php'; ?>

