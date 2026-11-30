
<?php

/**
 * Страница просмотра отдельного мероприятия Eventora.
 *
 * Получает идентификатор мероприятия
 * и передаёт его контроллеру EventController.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

$eventController = new EventController($pdo);

$event = null;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id !== false && $id !== null) {
    $event = $eventController->show((int) $id);
}

$pageTitle = $event['title'] ?? 'Мероприятие';
require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/views/events/show.php';
require_once __DIR__ . '/views/layouts/footer.php';

