<?php
/**
 * Точка входа личного кабинета пользователя.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = currentUser();
$events = (new EventController($pdo))->index(3);
$pageTitle = 'Личный кабинет';
$bodyClass = 'dashboard-page';
require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/views/user/dashboard.php';
require_once __DIR__ . '/views/layouts/footer.php';
