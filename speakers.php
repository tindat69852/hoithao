<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query('SELECT * FROM speakers ORDER BY id DESC');
$speakers = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1 class="display-6">Danh sách diễn giả</h1>
        <p class="text-muted mb-0">Các chuyên gia, nhà quản lý và diễn giả đang góp mặt trong hệ thống hội thảo.</p>
    </div>
</section>

<div class="container pb-5">
    <div class="row g-4">
        <?php if (!$speakers): ?>
            <div class="col-12"><div class="empty-state">Chưa có thông tin diễn giả.</div></div>
        <?php endif; ?>
        <?php foreach ($speakers as $speaker): ?>
            <div class="col-md-6 col-lg-4">
                <article class="card content-card h-100 text-center">
                    <div class="card-body">
                        <div class="speaker-avatar">DG</div>
                        <h5 class="fw-bold"><?= htmlspecialchars($speaker['full_name']) ?></h5>
                        <p class="text-muted mb-2"><?= htmlspecialchars($speaker['position']) ?></p>
                        <?php if (!empty($speaker['organization'])): ?>
                            <p class="small fw-semibold mb-3"><?= htmlspecialchars($speaker['organization']) ?></p>
                        <?php endif; ?>
                        <p class="small text-muted mb-0"><?= htmlspecialchars($speaker['biography']) ?></p>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
