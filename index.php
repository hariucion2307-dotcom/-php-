<?php

/**
 * Главная страница приложения Eventora.
 *
 * Отображает список мероприятий и основную информацию
 * о платформе.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

$pageTitle = 'Главная страница';

$eventController = new EventController($pdo);
$events = $eventController->index(6);

require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/views/events/index.php';
require_once __DIR__ . '/views/layouts/footer.php';