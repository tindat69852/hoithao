<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
    $status = (int)($_POST['status'] ?? 1);

    if ($fullName === '' || $email === '' || $password === '') {
        $errors[] = 'Vui lòng nhập họ tên, email và mật khẩu.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }

    if ($password !== '' && strlen($password) < 6) {
        $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email đã tồn tại.';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, phone, password, role, status, created_at) VALUES (:full_name, :email, :phone, :password, :role, :status, CURRENT_TIMESTAMP)');
        $stmt->execute([
            ':full_name' => $fullName,
            ':email' => $email,
            ':phone' => $phone,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role' => $role,
            ':status' => $status,
        ]);
        header('Location: index.php');
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="section-heading">
        <div>
            <h1 class="h2">Thêm tài khoản</h1>
            <p>Tạo tài khoản người dùng hoặc quản trị viên.</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <form method="post" class="detail-card p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Họ tên</label>
                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select">
                    <option value="user" <?= ($_POST['role'] ?? 'user') === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= ($_POST['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" <?= (int)($_POST['status'] ?? 1) === 1 ? 'selected' : '' ?>>Hoạt động</option>
                    <option value="0" <?= (int)($_POST['status'] ?? 1) === 0 ? 'selected' : '' ?>>Khóa</option>
                </select>
            </div>
        </div>
        <button class="btn btn-primary mt-4" type="submit">Lưu tài khoản</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
