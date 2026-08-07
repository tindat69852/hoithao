<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
function navActive(string $page, string $currentPage): string
{
    return $page === $currentPage ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý hội thảo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-mark">H</span>
            <span>Hội thảo</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link<?= navActive('index.php', $currentPage) ?>" href="index.php">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link<?= navActive('conferences.php', $currentPage) ?>" href="conferences.php">Hội thảo</a></li>
                <li class="nav-item"><a class="nav-link<?= navActive('speakers.php', $currentPage) ?>" href="speakers.php">Diễn giả</a></li>
                <li class="nav-item"><a class="nav-link<?= navActive('news.php', $currentPage) ?>" href="news.php">Tin tức</a></li>
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-lg-1">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link<?= navActive('profile.php', $currentPage) ?>" href="profile.php">Xin chào, <?= htmlspecialchars($_SESSION['full_name'] ?? 'User') ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Đăng xuất</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link<?= navActive('login.php', $currentPage) ?>" href="login.php">Đăng nhập</a></li>
                    <li class="nav-item"><a class="btn btn-light ms-lg-2" href="register.php">Đăng ký</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="site-shell">
