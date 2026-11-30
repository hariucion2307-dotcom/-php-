
<?php

/**
 * Страница бронирований пользователя Eventora.
 *
 * Отображает список билетов и бронирований
 * авторизованного пользователя.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$bookingController = new BookingController($pdo);

$bookings = $bookingController->index((int) $_SESSION['user_id']);
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle = 'Мои бронирования';
require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/views/user/bookings.php';
require_once __DIR__ . '/views/layouts/footer.php';
