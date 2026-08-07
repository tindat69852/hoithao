<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? '';
if ($redirect !== '' && (!preg_match('/^[a-zA-Z0-9_\\-\\.\\/\\?=&]+$/', $redirect) || str_starts_with($redirect, '/') || str_contains($redirect, '..'))) {
    $redirect = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Vui lòng nhập email và mật khẩu.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        if ($user && (int)$user['status'] !== 1) {
            $errors[] = 'Tài khoản đã bị khóa.';
        } elseif ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $target = $user['role'] === 'admin' ? 'admin/index.php' : ($redirect !== '' ? $redirect : 'index.php');
            header('Location: ' . $target);
            exit;
        } else {
            $errors[] = 'Email hoặc mật khẩu không đúng.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="auth-card p-4 p-md-5">
                <h1 class="h2 fw-bold mb-2">Đăng nhập</h1>
                <p class="text-muted mb-4">Truy cập hồ sơ và theo dõi các hội thảo bạn quan tâm.</p>
                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success">Đăng ký thành công. Bạn có thể đăng nhập ngay.</div>
                <?php endif; ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
                <form method="post">
                    <?php if ($redirect !== ''): ?>
                        <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Đăng nhập</button>
                </form>
                <p class="text-center text-muted small mt-4 mb-0">Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
