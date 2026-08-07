<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: index.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
    $status = (int)($_POST['status'] ?? 1);

    if ($fullName === '' || $email === '') {
        $errors[] = 'Vui lòng nhập họ tên và email.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }

    if ($password !== '' && strlen($password) < 6) {
        $errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
    }

    if ((int)$user['id'] === (int)$_SESSION['user_id'] && ($role !== 'admin' || $status !== 1)) {
        $errors[] = 'Không thể tự bỏ quyền admin hoặc khóa chính tài khoản đang đăng nhập.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1');
        $stmt->execute([':email' => $email, ':id' => $id]);
        if ($stmt->fetch()) {
            $errors[] = 'Email đã tồn tại.';
        }
    }

    if (!$errors) {
        if ($password !== '') {
            $stmt = $pdo->prepare('UPDATE users SET full_name = :full_name, email = :email, phone = :phone, password = :password, role = :role, status = :status WHERE id = :id');
            $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':phone' => $phone,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':role' => $role,
                ':status' => $status,
                ':id' => $id,
            ]);
        } else {
            $stmt = $pdo->prepare('UPDATE users SET full_name = :full_name, email = :email, phone = :phone, role = :role, status = :status WHERE id = :id');
            $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':phone' => $phone,
                ':role' => $role,
                ':status' => $status,
                ':id' => $id,
            ]);
        }

        if ((int)$user['id'] === (int)$_SESSION['user_id']) {
            $_SESSION['full_name'] = $fullName;
            $_SESSION['role'] = $role;
        }

        header('Location: index.php');
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="section-heading">
        <div>
            <h1 class="h2">Sửa tài khoản</h1>
            <p>Cập nhật thông tin, vai trò, trạng thái hoặc đặt lại mật khẩu.</p>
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
                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($_POST['full_name'] ?? $user['full_name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? $user['email']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? ($user['phone'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Mật khẩu mới</label>
                <input type="password" name="password" class="form-control" placeholder="Để trống nếu không đổi">
            </div>
            <div class="col-md-6">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select">
                    <option value="user" <?= ($_POST['role'] ?? $user['role']) === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= ($_POST['role'] ?? $user['role']) === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" <?= (int)($_POST['status'] ?? $user['status']) === 1 ? 'selected' : '' ?>>Hoạt động</option>
                    <option value="0" <?= (int)($_POST['status'] ?? $user['status']) === 0 ? 'selected' : '' ?>>Khóa</option>
                </select>
            </div>
        </div>
        <button class="btn btn-primary mt-4" type="submit">Cập nhật</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
