<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = (int)($_POST['status'] ?? 0);
    $stmt = $pdo->prepare('INSERT INTO categories (name, description, status) VALUES (:name, :description, :status)');
    $stmt->execute([':name' => $name, ':description' => $description, ':status' => $status]);
    header('Location: index.php');
    exit;
}

include __DIR__ . '/../includes/header.php';
?>
<div class="container py-4">
    <h2 class="mb-4">Thêm danh mục</h2>
    <form method="post" class="card p-4">
        <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1">Hiển thị</option>
                <option value="0">Ẩn</option>
            </select>
        </div>
        <button class="btn btn-primary" type="submit">Lưu</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
