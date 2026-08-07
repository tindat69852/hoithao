<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
requireAdmin();

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM conferences');
$totalConferences = $stmt->fetch()['total'];

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM users');
$totalUsers = $stmt->fetch()['total'];

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM speakers');
$totalSpeakers = $stmt->fetch()['total'];

$stmt = $pdo->query('SELECT COUNT(*) AS total FROM registrations');
$totalRegistrations = $stmt->fetch()['total'];

$stmt = $pdo->query('SELECT c.*, cat.name AS category_name, s.full_name AS speaker_name, COUNT(r.id) AS registration_count FROM conferences c JOIN categories cat ON cat.id = c.category_id LEFT JOIN speakers s ON s.id = c.speaker_id LEFT JOIN registrations r ON r.conference_id = c.id GROUP BY c.id ORDER BY c.id DESC LIMIT 5');
$latestConferences = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="container py-4">
    <div class="section-heading">
        <div>
            <h1 class="h2">Dashboard</h1>
            <p>Quản lý nhanh các hội thảo đang có trong hệ thống.</p>
        </div>
        <a href="conferences/create.php" class="btn btn-primary">Thêm hội thảo</a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card p-4 h-100">
                <p class="text-muted mb-1">Hội thảo</p>
                <h2 class="fw-bold mb-0"><?= (int)$totalConferences ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 h-100">
                <p class="text-muted mb-1">Tài khoản</p>
                <h2 class="fw-bold mb-0"><?= (int)$totalUsers ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 h-100">
                <p class="text-muted mb-1">Diễn giả</p>
                <h2 class="fw-bold mb-0"><?= (int)$totalSpeakers ?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-4 h-100">
                <p class="text-muted mb-1">Đăng ký</p>
                <h2 class="fw-bold mb-0"><?= (int)$totalRegistrations ?></h2>
            </div>
        </div>
    </div>

    <div class="detail-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Hội thảo mới nhất</h2>
                <p class="text-muted mb-0">Chọn một hội thảo để sửa nhanh thông tin.</p>
            </div>
            <a href="conferences/index.php" class="btn btn-outline-secondary align-self-md-start">Quản lý tất cả</a>
        </div>

        <?php if (!$latestConferences): ?>
            <div class="empty-state">Chưa có hội thảo nào.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tên hội thảo</th>
                            <th>Danh mục</th>
                            <th>Diễn giả</th>
                            <th>Đăng ký</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latestConferences as $conference): ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($conference['title']) ?></td>
                                <td><?= htmlspecialchars($conference['category_name']) ?></td>
                                <td><?= htmlspecialchars($conference['speaker_name'] ?? 'Chưa có') ?></td>
                                <td><?= (int)$conference['registration_count'] ?> người</td>
                                <td><?= (int)$conference['status'] === 1 ? 'Hiển thị' : 'Ẩn' ?></td>
                                <td class="text-end">
                                    <a href="conferences/registrations.php?id=<?= (int)$conference['id'] ?>" class="btn btn-sm btn-outline-secondary">Người đăng ký</a>
                                    <a href="conferences/edit.php?id=<?= (int)$conference['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                    <a href="conferences/delete.php?id=<?= (int)$conference['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa hội thảo này?')">Xóa</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
