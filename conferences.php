<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$search = trim($_GET['search'] ?? '');
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$query = 'SELECT c.*, cat.name AS category_name FROM conferences c JOIN categories cat ON cat.id = c.category_id WHERE c.status = 1';
$params = [];
if ($search !== '') {
    $query .= ' AND c.title LIKE :search';
    $params[':search'] = '%' . $search . '%';
}
if ($categoryId > 0) {
    $query .= ' AND c.category_id = :category_id';
    $params[':category_id'] = $categoryId;
}
$query .= ' ORDER BY c.start_time ASC';

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$conferences = $stmt->fetchAll();

$stmt = $pdo->query('SELECT * FROM categories WHERE status = 1 ORDER BY name ASC');
$categories = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1 class="display-6">Danh sách hội thảo</h1>
        <p class="text-muted mb-0">Tìm kiếm chương trình phù hợp theo chủ đề, địa điểm và thời gian tổ chức.</p>
    </div>
</section>

<div class="container pb-5">
    <div class="filter-panel p-3 p-md-4 mb-4">
        <div class="row g-3">
            <div class="col-lg-8">
                <form id="searchForm" class="d-flex gap-2">
                    <input type="text" id="keyword" name="search" class="form-control" placeholder="Tìm kiếm hội thảo" value="<?= htmlspecialchars($search) ?>">
                    <button class="btn btn-primary" type="submit">Tìm kiếm</button>
                </form>
            </div>
            <div class="col-lg-4">
                <form method="get" class="d-flex gap-2">
                    <?php if ($search !== ''): ?>
                        <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                    <?php endif; ?>
                    <select name="category" class="form-select">
                        <option value="0">Tất cả danh mục</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int)$category['id'] ?>" <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-outline-secondary" type="submit">Lọc</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php if (!$conferences): ?>
            <div class="col-12"><div class="empty-state">Không tìm thấy hội thảo phù hợp.</div></div>
        <?php endif; ?>
        <?php foreach ($conferences as $conference): ?>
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
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
