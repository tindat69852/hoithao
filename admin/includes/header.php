<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$adminPos = strpos($scriptName, '/admin/');
$basePath = $adminPos === false ? '' : substr($scriptName, 0, $adminPos);
$adminPath = $basePath . '/admin';
$currentPage = basename($scriptName);
$currentDir = basename(dirname($scriptName));

function adminNavActive(string $section, string $currentDir, string $currentPage): string
{
    if ($section === 'dashboard') {
        return $currentPage === 'index.php' && $currentDir === 'admin' ? ' active' : '';
    }

    return $section === $currentDir ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($basePath) ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= htmlspecialchars($adminPath) ?>/index.php">
            <span class="brand-mark">A</span>
            <span>Admin Panel</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Mở menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link<?= adminNavActive('dashboard', $currentDir, $currentPage) ?>" href="<?= htmlspecialchars($adminPath) ?>/index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link<?= adminNavActive('conferences', $currentDir, $currentPage) ?>" href="<?= htmlspecialchars($adminPath) ?>/conferences/index.php">Hội thảo</a></li>
                <li class="nav-item"><a class="nav-link<?= adminNavActive('users', $currentDir, $currentPage) ?>" href="<?= htmlspecialchars($adminPath) ?>/users/index.php">Tài khoản</a></li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($basePath) ?>/index.php">Xem trang</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($basePath) ?>/logout.php">Đăng xuất</a></li>
            </ul>
        </div>
    </div>
</nav>
<main class="site-shell">
