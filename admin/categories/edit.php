<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$category = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = (int)($_POST['status'] ?? 0);
    $stmt = $pdo->prepare('UPDATE categories SET name = :name, description = :description, status = :status WHERE id = :id');
    $stmt->execute([':name' => $name, ':description' => $description, ':status' => $status, ':id' => $id]);
    header('Location: index.php');
    exit;
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h2 class="mb-4">Sửa danh mục</h2>
    <form method="post" class="card p-4">
        <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($category['description']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= (int)$category['status'] === 1 ? 'selected' : '' ?>>Hiển thị</option>
                <option value="0" <?= (int)$category['status'] === 0 ? 'selected' : '' ?>>Ẩn</option>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Cập nhật</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
