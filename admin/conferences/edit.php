<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

function findOrCreateCategory(PDO $pdo, string $name): int
{
    $stmt = $pdo->prepare('SELECT id FROM categories WHERE lower(name) = lower(:name) LIMIT 1');
    $stmt->execute([':name' => $name]);
    $category = $stmt->fetch();
    if ($category) {
        return (int)$category['id'];
    }

    $stmt = $pdo->prepare('INSERT INTO categories (name, description, status) VALUES (:name, :description, 1)');
    $stmt->execute([':name' => $name, ':description' => '']);
    return (int)$pdo->lastInsertId();
}

function findOrCreateSpeaker(PDO $pdo, string $name): ?int
{
    if ($name === '') {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id FROM speakers WHERE lower(full_name) = lower(:name) LIMIT 1');
    $stmt->execute([':name' => $name]);
    $speaker = $stmt->fetch();
    if ($speaker) {
        return (int)$speaker['id'];
    }

    $stmt = $pdo->prepare('INSERT INTO speakers (full_name, position, organization, email, phone, biography) VALUES (:full_name, :position, :organization, :email, :phone, :biography)');
    $stmt->execute([
        ':full_name' => $name,
        ':position' => '',
        ':organization' => '',
        ':email' => '',
        ':phone' => '',
        ':biography' => '',
    ]);
    return (int)$pdo->lastInsertId();
}

function makeSlug(string $title): string
{
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $title), '-'));
    return $slug !== '' ? $slug : 'hoi-thao-' . time();
}

function datetimeLocalValue(?string $value): string
{
    if (!$value) {
        return '';
    }

    return str_replace(' ', 'T', substr($value, 0, 16));
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT c.*, cat.name AS category_name, s.full_name AS speaker_name FROM conferences c JOIN categories cat ON cat.id = c.category_id LEFT JOIN speakers s ON s.id = c.speaker_id WHERE c.id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$conference = $stmt->fetch();

if (!$conference) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $categoryName = trim($_POST['category_name'] ?? '');
    $speakerName = trim($_POST['speaker_name'] ?? '');
    $shortDescription = trim($_POST['short_description'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $startTime = trim($_POST['start_time'] ?? '');
    $endTime = trim($_POST['end_time'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 0);
    $status = (int)($_POST['status'] ?? 0);

    if ($title === '' || $categoryName === '' || $shortDescription === '' || $content === '' || $location === '' || $startTime === '' || $endTime === '') {
        $errors[] = 'Vui lòng điền đầy đủ thông tin bắt buộc.';
    }

    if ($capacity <= 0) {
        $errors[] = 'Sức chứa phải lớn hơn 0.';
    }

    if (!$errors) {
        $categoryId = findOrCreateCategory($pdo, $categoryName);
        $speakerId = findOrCreateSpeaker($pdo, $speakerName);

        $stmt = $pdo->prepare('UPDATE conferences SET category_id = :category_id, speaker_id = :speaker_id, title = :title, slug = :slug, short_description = :short_description, content = :content, location = :location, start_time = :start_time, end_time = :end_time, capacity = :capacity, status = :status WHERE id = :id');
        $stmt->execute([
            ':category_id' => $categoryId,
            ':speaker_id' => $speakerId,
            ':title' => $title,
            ':slug' => makeSlug($title),
            ':short_description' => $shortDescription,
            ':content' => $content,
            ':location' => $location,
            ':start_time' => $startTime,
            ':end_time' => $endTime,
            ':capacity' => $capacity,
            ':status' => $status,
            ':id' => $id,
        ]);
        header('Location: index.php');
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
    <div class="section-heading">
        <div>
            <h1 class="h2">Sửa hội thảo</h1>
            <p>Cập nhật thông tin hội thảo, danh mục và diễn giả ngay tại một form.</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>

    <form method="post" class="detail-card p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên hội thảo</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($_POST['title'] ?? $conference['title']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Danh mục</label>
                <input type="text" name="category_name" class="form-control" value="<?= htmlspecialchars($_POST['category_name'] ?? $conference['category_name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Diễn giả</label>
                <input type="text" name="speaker_name" class="form-control" value="<?= htmlspecialchars($_POST['speaker_name'] ?? ($conference['speaker_name'] ?? '')) ?>" placeholder="Nhập tên diễn giả">
            </div>
            <div class="col-md-6">
                <label class="form-label">Sức chứa</label>
                <input type="number" name="capacity" class="form-control" value="<?= htmlspecialchars($_POST['capacity'] ?? (string)(int)$conference['capacity']) ?>" min="1">
            </div>
            <div class="col-12">
                <label class="form-label">Mô tả ngắn</label>
                <input type="text" name="short_description" class="form-control" value="<?= htmlspecialchars($_POST['short_description'] ?? $conference['short_description']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Nội dung</label>
                <textarea name="content" rows="5" class="form-control" required><?= htmlspecialchars($_POST['content'] ?? $conference['content']) ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Địa điểm</label>
                <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($_POST['location'] ?? $conference['location']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Bắt đầu</label>
                <input type="datetime-local" name="start_time" class="form-control" value="<?= htmlspecialchars($_POST['start_time'] ?? datetimeLocalValue($conference['start_time'])) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kết thúc</label>
                <input type="datetime-local" name="end_time" class="form-control" value="<?= htmlspecialchars($_POST['end_time'] ?? datetimeLocalValue($conference['end_time'])) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" <?= (int)($_POST['status'] ?? $conference['status']) === 1 ? 'selected' : '' ?>>Hiển thị</option>
                    <option value="0" <?= (int)($_POST['status'] ?? $conference['status']) === 0 ? 'selected' : '' ?>>Ẩn</option>
                </select>
            </div>
        </div>
        <button class="btn btn-primary mt-4" type="submit">Cập nhật</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
