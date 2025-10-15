<?php
require_once '../../../includes/init.php';
requireUser();

$pageTitle = 'Surat Keluar';
$currentPage = 'surat-keluar';

$user = currentUser();
$userId = $user['id'];

include '../../../layouts/header-user.php';
?>

<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold">Data Surat Keluar Saya</h6>
        <a href="create.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah Surat
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No Surat</th>
                        <th>Penerima</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM surat_keluar WHERE user_id = $userId ORDER BY created_at DESC";
                    $result = getConnection()->query($query);
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo escape($row['no_surat']); ?></td>
                            <td><?php echo escape($row['penerima']); ?></td>
                            <td><?php echo formatTanggalIndonesia($row['tanggal']); ?></td>
                            <td><?php echo escape($row['perihal']); ?></td>
                            <td>
                                <a href="show.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../../layouts/footer-user.php'; ?>

