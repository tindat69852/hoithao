<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare('SELECT c.*, cat.name AS category_name FROM conferences c JOIN categories cat ON cat.id = c.category_id WHERE c.id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$conference = $stmt->fetch();

if (!$conference) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT r.*, u.full_name, u.email, u.phone, u.role FROM registrations r JOIN users u ON u.id = r.user_id WHERE r.conference_id = :conference_id ORDER BY r.registered_at DESC');
$stmt->execute([':conference_id' => $id]);
$registrations = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="section-heading">
        <div>
            <h1 class="h2">Người đăng ký</h1>
            <p><?= htmlspecialchars($conference['title']) ?> - <?= count($registrations) ?> người đã đăng ký.</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="detail-card p-3 p-md-4">
        <?php if (!$registrations): ?>
            <div class="empty-state">Hội thảo này chưa có người đăng ký.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Trạng thái</th>
                            <th>Ghi chú</th>
                            <th>Thời gian đăng ký</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registrations as $index => $registration): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($registration['full_name']) ?></td>
                                <td><?= htmlspecialchars($registration['email']) ?></td>
                                <td><?= htmlspecialchars($registration['phone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($registration['status']) ?></td>
                                <td><?= htmlspecialchars($registration['note'] ?? '') ?></td>
                                <td><?= htmlspecialchars($registration['registered_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
