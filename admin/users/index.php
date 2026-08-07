<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$stmt = $pdo->query('SELECT u.*, COUNT(r.id) AS registration_count FROM users u LEFT JOIN registrations r ON r.user_id = u.id GROUP BY u.id ORDER BY u.id DESC');
$users = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="section-heading">
        <div>
            <h1 class="h2">Quản lý tài khoản</h1>
            <p>Xem, thêm, sửa, khóa hoặc xóa tài khoản người dùng trong hệ thống.</p>
        </div>
        <a href="create.php" class="btn btn-primary">Thêm tài khoản</a>
    </div>

    <div class="detail-card p-3 p-md-4">
        <?php if (!$users): ?>
            <div class="empty-state">Chưa có tài khoản nào.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Đăng ký</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= (int)$user['id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($user['full_name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['phone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                                <td><?= (int)$user['registration_count'] ?></td>
                                <td><?= (int)$user['status'] === 1 ? 'Đang hoạt động' : 'Đã khóa' ?></td>
                                <td class="text-end">
                                    <a href="edit.php?id=<?= (int)$user['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                    <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>
                                        <a href="delete.php?id=<?= (int)$user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa tài khoản này?')">Xóa</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
