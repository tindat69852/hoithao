<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query('SELECT n.*, u.full_name FROM news n JOIN users u ON u.id = n.user_id WHERE n.status = 1 ORDER BY n.created_at DESC');
$news = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1 class="display-6">Tin tức</h1>
        <p class="text-muted mb-0">Thông báo mới nhất từ ban tổ chức và các cập nhật liên quan đến lịch trình.</p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        <?php if (!$news): ?>
            <div class="col-12"><div class="empty-state">Chưa có tin tức nào được đăng.</div></div>
        <?php endif; ?>
        <?php foreach ($news as $item): ?>
            <div class="col-md-6">
                <article class="card content-card h-100">
                    <div class="card-body">
                        <h5 class="fw-bold"><?= htmlspecialchars($item['title']) ?></h5>
                        <p class="text-muted small">Đăng bởi <?= htmlspecialchars($item['full_name']) ?></p>
                        <p class="mb-0"><?= htmlspecialchars($item['summary']) ?></p>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
