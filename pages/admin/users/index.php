<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Manajemen User';
$currentPage = 'users';

include '../../../layouts/header-admin.php';
?>

<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold">Data User</h6>
        <a href="create.php" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Tambah User
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered datatable" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT u.*, r.nama as role_name 
                              FROM users u 
                              LEFT JOIN roles r ON u.role_id = r.id 
                              ORDER BY u.created_at DESC";
                    $result = getConnection()->query($query);
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo escape($row['name']); ?></td>
                            <td><?php echo escape($row['email']); ?></td>
                            <td>
                                <?php if ($row['role_name'] == 'Admin'): ?>
                                    <span class="badge bg-danger">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-info">User</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo formatTanggalIndonesia(date('Y-m-d', strtotime($row['created_at']))); ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <?php if ($row['id'] != currentUser()['id']): ?>
                                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirmDelete()">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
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

