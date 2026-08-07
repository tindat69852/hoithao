<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$stmt = $pdo->query('SELECT c.*, cat.name AS category_name, s.full_name AS speaker_name, COUNT(r.id) AS registration_count FROM conferences c JOIN categories cat ON cat.id = c.category_id LEFT JOIN speakers s ON s.id = c.speaker_id LEFT JOIN registrations r ON r.conference_id = c.id GROUP BY c.id ORDER BY c.id DESC');
$conferences = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="section-heading">
        <div>
            <h1 class="h2">Quản lý hội thảo</h1>
            <p>Thêm, sửa hoặc xóa các chương trình đang hiển thị ngoài website.</p>
        </div>
        <a href="create.php" class="btn btn-primary">Thêm mới</a>
    </div>

    <div class="detail-card p-3 p-md-4">
        <?php if (!$conferences): ?>
            <div class="empty-state">Chưa có hội thảo nào.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tên hội thảo</th>
                            <th>Danh mục</th>
                            <th>Diễn giả</th>
                            <th>Đăng ký</th>
                            <th>Trạng thái</th>
                            <th class="text-end">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($conferences as $conference): ?>
                            <tr>
                                <td><?= (int)$conference['id'] ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($conference['title']) ?></td>
                                <td><?= htmlspecialchars($conference['category_name']) ?></td>
                                <td><?= htmlspecialchars($conference['speaker_name'] ?? 'Chưa có') ?></td>
                                <td><?= (int)$conference['registration_count'] ?> người</td>
                                <td><?= (int)$conference['status'] === 1 ? 'Hiển thị' : 'Ẩn' ?></td>
                                <td class="text-end">
                                    <a href="registrations.php?id=<?= (int)$conference['id'] ?>" class="btn btn-sm btn-outline-secondary">Người đăng ký</a>
                                    <a href="edit.php?id=<?= (int)$conference['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                    <a href="delete.php?id=<?= (int)$conference['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa hội thảo này?')">Xóa</a>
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
