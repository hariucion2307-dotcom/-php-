
<?php

/**
 * Общий заголовок приложения Eventora.
 *
 * Содержит HTML-структуру страницы и подключает навигацию.
 *
 * @package Eventora
 */

$user = currentUser();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle ?? 'Eventora') ?></title>

    <link rel="stylesheet" href="public/css/style.css">
    <script src="public/js/script.js" defer></script>
</head>
<body class="<?= e($bodyClass ?? '') ?>">

<header class="site-header">
    <div class="container">

        <div class="brand-block">
            <a href="index.php" class="logo">Eventora</a>
            <p class="brand-tagline">
                Платформа для организации мероприятий и продажи билетов
            </p>
        </div>

        <?php require __DIR__ . '/navbar.php'; ?>

    </div>
</header>

<main class="main-content">
    <div class="container">
