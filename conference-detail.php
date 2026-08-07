<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: conferences.php');
    exit;
}

$stmt = $pdo->prepare('SELECT c.*, cat.name AS category_name, s.full_name AS speaker_name FROM conferences c JOIN categories cat ON cat.id = c.category_id LEFT JOIN speakers s ON s.id = c.speaker_id WHERE c.id = :id AND c.status = 1');
$stmt->execute([':id' => $id]);
$conference = $stmt->fetch();

if (!$conference) {
    header('Location: conferences.php');
    exit;
}

$message = '';
$messageType = 'success';

$stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM registrations WHERE conference_id = :conference_id');
$stmt->execute([':conference_id' => $id]);
$registeredCount = (int)$stmt->fetch()['total'];

$userRegistration = null;
if (isLoggedIn()) {
    $stmt = $pdo->prepare('SELECT * FROM registrations WHERE user_id = :user_id AND conference_id = :conference_id LIMIT 1');
    $stmt->execute([
        ':user_id' => $_SESSION['user_id'],
        ':conference_id' => $id,
    ]);
    $userRegistration = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    if ($userRegistration) {
        $message = 'Bạn đã đăng ký hội thảo này rồi.';
        $messageType = 'info';
    } elseif ($registeredCount >= (int)$conference['capacity']) {
        $message = 'Hội thảo đã đủ số lượng đăng ký.';
        $messageType = 'danger';
    } else {
        $note = trim($_POST['note'] ?? '');
        $stmt = $pdo->prepare('INSERT INTO registrations (user_id, conference_id, status, note, registered_at) VALUES (:user_id, :conference_id, :status, :note, CURRENT_TIMESTAMP)');
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':conference_id' => $id,
            ':status' => 'pending',
            ':note' => $note,
        ]);

        $message = 'Đăng ký hội thảo thành công.';
        $messageType = 'success';
        $registeredCount++;

        $stmt = $pdo->prepare('SELECT * FROM registrations WHERE user_id = :user_id AND conference_id = :conference_id LIMIT 1');
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':conference_id' => $id,
        ]);
        $userRegistration = $stmt->fetch();
    }
}

$remainingSeats = max(0, (int)$conference['capacity'] - $registeredCount);

include __DIR__ . '/includes/header.php';
?>

<section class="detail-hero py-5">
    <div class="container">
        <span class="badge badge-soft mb-3"><?= htmlspecialchars($conference['category_name']) ?></span>
        <h1 class="display-6 fw-bold mb-3"><?= htmlspecialchars($conference['title']) ?></h1>
        <p class="text-muted mb-0">Diễn giả: <?= htmlspecialchars($conference['speaker_name'] ?? 'Đang cập nhật') ?></p>
    </div>
</section>

<div class="container py-5">
    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="detail-card p-4 p-md-5">
                <h2 class="h4 fw-bold mb-3">Nội dung chương trình</h2>
                <div class="text-muted lh-lg">
                    <?= nl2br(htmlspecialchars($conference['content'])) ?>
                </div>
            </article>
        </div>
        <div class="col-lg-4">
            <aside class="detail-card p-4">
                <h2 class="h5 fw-bold mb-3">Thông tin hội thảo</h2>
                <div class="meta-list">
                    <span><strong>Địa điểm:</strong> <?= htmlspecialchars($conference['location']) ?></span>
                    <span><strong>Bắt đầu:</strong> <?= htmlspecialchars($conference['start_time']) ?></span>
                    <span><strong>Kết thúc:</strong> <?= htmlspecialchars($conference['end_time']) ?></span>
                    <span><strong>Sức chứa:</strong> <?= (int)$conference['capacity'] ?> người</span>
                    <span><strong>Còn lại:</strong> <?= $remainingSeats ?> chỗ</span>
                </div>

                <hr class="my-4">

                <?php if (!isLoggedIn()): ?>
                    <a href="login.php?redirect=conference-detail.php?id=<?= (int)$conference['id'] ?>" class="btn btn-primary w-100">Đăng nhập để đăng ký</a>
                <?php elseif ($userRegistration): ?>
                    <div class="alert alert-success mb-3">Bạn đã đăng ký hội thảo này.</div>
                    <button class="btn btn-outline-secondary w-100" type="button" disabled>Đã đăng ký</button>
                <?php elseif ($remainingSeats <= 0): ?>
                    <button class="btn btn-outline-secondary w-100" type="button" disabled>Đã đủ chỗ</button>
                <?php else: ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Ghi chú</label>
                            <textarea name="note" rows="3" class="form-control" placeholder="Thông tin thêm nếu cần"></textarea>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Đăng ký hội thảo</button>
                    </form>
                <?php endif; ?>

                <a href="conferences.php" class="btn btn-outline-secondary w-100 mt-3">Quay lại danh sách</a>
            </aside>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
