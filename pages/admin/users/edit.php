<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Edit User';
$currentPage = 'users';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    setFlash('error', 'ID tidak valid');
    redirect('pages/admin/users/index.php');
}

// Get user data
$query = "SELECT * FROM users WHERE id = ? LIMIT 1";
$result = executeQuery($query, [$id], 'i');

if (!$result['success'] || $result['result']->num_rows === 0) {
    setFlash('error', 'Data tidak ditemukan');
    redirect('pages/admin/users/index.php');
}

$data = $result['result']->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCSRF();
    
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = (int)($_POST['role_id'] ?? 0);
    
    if (empty($name) || empty($email) || $role_id === 0) {
        setFlash('error', 'Nama, email, dan role harus diisi');
    } elseif (!validateEmail($email)) {
        setFlash('error', 'Format email tidak valid');
    } else {
        // Check if email exists (except current user)
        $checkQuery = "SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1";
        $checkResult = executeQuery($checkQuery, [$email, $id], 'si');
        
        if ($checkResult['success'] && $checkResult['result']->num_rows > 0) {
            setFlash('error', 'Email sudah digunakan user lain');
        } else {
            // Update with or without password
            if (!empty($password)) {
                if (!validateMinLength($password, 6)) {
                    setFlash('error', 'Password minimal 6 karakter');
                    redirect('edit.php?id=' . $id);
                }
                $hashedPassword = hashPassword($password);
                $query = "UPDATE users SET name = ?, email = ?, password = ?, role_id = ?, updated_at = NOW() WHERE id = ?";
                $result = executeUpdate($query, [$name, $email, $hashedPassword, $role_id, $id], 'sssii');
            } else {
                $query = "UPDATE users SET name = ?, email = ?, role_id = ?, updated_at = NOW() WHERE id = ?";
                $result = executeUpdate($query, [$name, $email, $role_id, $id], 'ssii');
            }
            
            if ($result['success']) {
                setFlash('success', 'User berhasil diupdate');
                redirect('pages/admin/users/index.php');
            } else {
                setFlash('error', 'Gagal mengupdate user: ' . $result['error']);
            }
        }
    }
}

// Get roles
$rolesQuery = "SELECT * FROM roles ORDER BY id";
$roles = getConnection()->query($rolesQuery);

include '../../../layouts/header-admin.php';
?>

<div class="card shadow mb-4">
    <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
        <h6 class="m-0 font-weight-bold text-white">Form Edit User</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php echo csrfField(); ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control form-control-lg" required value="<?php echo escape($data['name']); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control form-control-lg" required value="<?php echo escape($data['email']); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-control-lg" placeholder="Kosongkan jika tidak ingin mengubah password">
                <small class="text-muted">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter jika diisi.</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="role_id" class="form-select form-select-lg" required>
                    <option value="">Pilih Role</option>
                    <?php while ($role = $roles->fetch_assoc()): ?>
                        <option value="<?php echo $role['id']; ?>" <?php echo ($role['id'] == $data['role_id']) ? 'selected' : ''; ?>>
                            <?php echo escape($role['nama']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save"></i> Update
                </button>
                <a href="index.php" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../../../layouts/footer-admin.php'; ?>

