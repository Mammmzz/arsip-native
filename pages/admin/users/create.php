<?php
require_once '../../../includes/init.php';
requireAdmin();

$pageTitle = 'Tambah User';
$currentPage = 'users';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCSRF();
    
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = (int)($_POST['role_id'] ?? 0);
    
    if (empty($name) || empty($email) || empty($password) || $role_id === 0) {
        setFlash('error', 'Semua field harus diisi');
    } elseif (!validateEmail($email)) {
        setFlash('error', 'Format email tidak valid');
    } elseif (!validateMinLength($password, 6)) {
        setFlash('error', 'Password minimal 6 karakter');
    } else {
        // Check if email exists
        $checkQuery = "SELECT id FROM users WHERE email = ? LIMIT 1";
        $checkResult = executeQuery($checkQuery, [$email], 's');
        
        if ($checkResult['success'] && $checkResult['result']->num_rows > 0) {
            setFlash('error', 'Email sudah terdaftar');
        } else {
            $hashedPassword = hashPassword($password);
            
            $query = "INSERT INTO users (name, email, password, role_id, created_at, updated_at) 
                      VALUES (?, ?, ?, ?, NOW(), NOW())";
            $result = executeUpdate($query, [$name, $email, $hashedPassword, $role_id], 'sssi');
            
            if ($result['success']) {
                setFlash('success', 'User berhasil ditambahkan');
                redirect('pages/admin/users/index.php');
            } else {
                setFlash('error', 'Gagal menambahkan user: ' . $result['error']);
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
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <h6 class="m-0 font-weight-bold text-white">Form Tambah User</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <?php echo csrfField(); ?>
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control form-control-lg" required placeholder="Masukkan nama lengkap">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control form-control-lg" required placeholder="user@example.com">
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control form-control-lg" required placeholder="Minimal 6 karakter">
                <small class="text-muted">Password minimal 6 karakter</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <select name="role_id" class="form-select form-select-lg" required>
                    <option value="">Pilih Role</option>
                    <?php while ($role = $roles->fetch_assoc()): ?>
                        <option value="<?php echo $role['id']; ?>"><?php echo escape($role['nama']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save"></i> Simpan
                </button>
                <a href="index.php" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../../../layouts/footer-admin.php'; ?>

