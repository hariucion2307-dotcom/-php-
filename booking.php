
<?php

/**
 * Страница бронирования билетов Eventora.
 *
 * Передаёт обработку бронирования контроллеру BookingController.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

$ifNotLoggedIn = !isLoggedIn();
if ($ifNotLoggedIn) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: events.php');
    exit;
}

requireValidCsrfToken();

$bookingController = new BookingController($pdo);

$result = $bookingController->create([
    'user_id' => $_SESSION['user_id'],
    'event_id' => $_POST['event_id'] ?? 0,
    'quantity' => $_POST['quantity'] ?? 0
]);

if ($result['success']) {
    $_SESSION['flash_success'] = $result['message'];
    header('Location: my_bookings.php');
} else {
    $_SESSION['flash_error'] = $result['message'];
    $eventId = filter_var($_POST['event_id'] ?? 0, FILTER_VALIDATE_INT);
    header('Location: event.php?id=' . (int) $eventId);
}
exit;

