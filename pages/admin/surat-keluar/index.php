<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Surat Keluar';
$currentPage = 'surat-keluar';

include '../../../layouts/header-admin.php';
?>

<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold">Data Surat Keluar</h6>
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
                        <th>User</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT sk.*, u.name as user_name 
                              FROM surat_keluar sk 
                              LEFT JOIN users u ON sk.user_id = u.id 
                              ORDER BY sk.created_at DESC";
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
                            <td><?php echo escape($row['user_name']); ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="show.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm" title="Lihat">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirmDelete()">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../../layouts/footer-admin.php'; ?>

