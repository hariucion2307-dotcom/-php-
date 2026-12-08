<?php
$pageTitle = $pageTitle ?? 'Eventora — мероприятия рядом';
$notice = take_flash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#16152a">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="/index.php" class="logo" aria-label="Eventora — главная">
            <span class="logo-mark">e</span> eventora
        </a>
        <nav class="main-nav" aria-label="Главная навигация">
            <a href="/index.php">Мероприятия</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="/bookings.php">Мои билеты</a>
                <a href="/dashboard.php">Кабинет</a>
                <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>
                    <a href="/views/admin/index.php">Администрирование</a>
                <?php endif; ?>
                <form action="/logout.php" method="post" class="nav-logout">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="nav-link" type="submit">Выйти</button>
                </form>
            <?php else: ?>
                <a href="/login.php">Войти</a>
                <a class="nav-cta" href="/register.php">Создать аккаунт</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container page-content">
    <?php if ($notice !== null): ?>
        <div class="alert alert-<?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div>
    <?php endif; ?>
