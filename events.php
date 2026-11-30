<?php

/**
 * Страница списка мероприятий Eventora.
 *
 * Передаёт запрос контроллеру EventController.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

$eventController = new EventController($pdo);
$search = trim($_GET['search'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT);
$categories = (new Category($pdo))->getAll();
$errors = [];

if (isset($_GET['category_id']) && $_GET['category_id'] !== '' && $categoryId === false) {
    $errors[] = 'Выберите корректную категорию.';
    $categoryId = null;
}

if ($search !== '' || ($categoryId !== false && $categoryId !== null)) {
    try {
        $events = $eventController->search(
            $search,
            $categoryId === false ? null : $categoryId
        );
    } catch (InvalidArgumentException $e) {
        $events = [];
        $errors[] = $e->getMessage();
    }
    $searchTerm = $search;
    $page = 'views/events/search.php';
} else {
    $events = $eventController->index();
    $page = 'views/events/index.php';
}

$pageTitle = $search !== '' ? 'Результаты поиска' : 'Мероприятия';
require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/' . $page;
require_once __DIR__ . '/views/layouts/footer.php';