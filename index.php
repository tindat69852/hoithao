<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$stmt = $pdo->query('SELECT c.*, cat.name AS category_name FROM conferences c JOIN categories cat ON cat.id = c.category_id WHERE c.status = 1 ORDER BY c.start_time ASC LIMIT 6');
$featuredConferences = $stmt->fetchAll();

$stmt = $pdo->query('SELECT * FROM speakers ORDER BY id DESC LIMIT 4');
$speakers = $stmt->fetchAll();

$stmt = $pdo->query('SELECT * FROM news WHERE status = 1 ORDER BY created_at DESC LIMIT 3');
$news = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-8 col-lg-9">
                <span class="hero-kicker">Nền tảng tổ chức sự kiện</span>
                <h1 class="display-4 fw-bold">Quản lý hội thảo chuyên nghiệp, rõ ràng và dễ tham gia</h1>
                <p class="lead mt-3">Theo dõi lịch hội thảo, thông tin diễn giả, tin tức mới và hồ sơ cá nhân trong một trải nghiệm gọn gàng cho cả ban tổ chức lẫn người tham dự.</p>
                <div class="hero-actions">
                    <a href="conferences.php" class="btn btn-light btn-lg">Xem hội thảo</a>
                    <a href="register.php" class="btn btn-outline-light btn-lg">Đăng ký tham gia</a>
                </div>
                <div class="hero-stats">
                    <div class="stat-tile">
                        <strong><?= count($featuredConferences) ?>+</strong>
                        <span>hội thảo nổi bật</span>
                    </div>
                    <div class="stat-tile">
                        <strong><?= count($speakers) ?>+</strong>
                        <span>diễn giả cập nhật</span>
                    </div>
                    <div class="stat-tile">
                        <strong><?= count($news) ?>+</strong>
                        <span>bản tin mới</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="section-heading">
        <div>
            <h2>Hội thảo sắp diễn ra</h2>
            <p>Các chương trình mới nhất đang mở cho người tham dự theo dõi và đăng ký.</p>
        </div>
        <a href="conferences.php" class="btn btn-outline-secondary">Xem tất cả</a>
    </div>
    <div class="row g-4">
        <?php if (!$featuredConferences): ?>
            <div class="col-12"><div class="empty-state">Chưa có hội thảo nào được công bố.</div></div>
        <?php endif; ?>
        <?php foreach ($featuredConferences as $conference): ?>
            <div class="col-md-6 col-lg-4">
                <article class="card content-card h-100">
                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-soft align-self-start mb-3"><?= htmlspecialchars($conference['category_name']) ?></span>
                        <h5 class="card-title fw-bold"><?= htmlspecialchars($conference['title']) ?></h5>
                        <p class="text-muted small flex-grow-1"><?= htmlspecialchars($conference['short_description']) ?></p>
                        <div class="meta-list mb-3">
                            <span><strong>Địa điểm:</strong> <?= htmlspecialchars($conference['location']) ?></span>
                            <span><strong>Thời gian:</strong> <?= htmlspecialchars($conference['start_time']) ?></span>
                        </div>
                        <a href="conference-detail.php?id=<?= (int)$conference['id'] ?>" class="btn btn-primary">Xem chi tiết</a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="section-heading mt-5">
        <div>
            <h2>Diễn giả nổi bật</h2>
            <p>Những chuyên gia đang đồng hành cùng các chương trình hội thảo.</p>
        </div>
        <a href="speakers.php" class="btn btn-outline-secondary">Xem diễn giả</a>
    </div>
    <div class="row g-4">
        <?php if (!$speakers): ?>
            <div class="col-12"><div class="empty-state">Chưa có thông tin diễn giả.</div></div>
        <?php endif; ?>
        <?php foreach ($speakers as $speaker): ?>
            <div class="col-md-6 col-lg-3">
                <article class="card content-card h-100 text-center">
                    <div class="card-body">
                        <div class="speaker-avatar">DG</div>
                        <h5 class="fw-bold"><?= htmlspecialchars($speaker['full_name']) ?></h5>
                        <p class="text-muted mb-2"><?= htmlspecialchars($speaker['position']) ?></p>
                        <p class="small mb-0"><?= htmlspecialchars($speaker['organization']) ?></p>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="section-heading mt-5">
        <div>
            <h2>Tin tức mới</h2>
            <p>Cập nhật nhanh các thông báo và thay đổi lịch trình quan trọng.</p>
        </div>
        <a href="news.php" class="btn btn-outline-secondary">Xem tin tức</a>
    </div>
    <div class="row g-4">
        <?php if (!$news): ?>
            <div class="col-12"><div class="empty-state">Chưa có tin tức mới.</div></div>
        <?php endif; ?>
        <?php foreach ($news as $item): ?>
            <div class="col-md-4">
                <article class="card content-card h-100">
                    <div class="card-body">
                        <h5 class="fw-bold"><?= htmlspecialchars($item['title']) ?></h5>
                        <p class="text-muted small mb-0"><?= htmlspecialchars($item['summary']) ?></p>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
