<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

$errors = [];
$formValues = [
    'title' => '',
    'description' => '',
    'event_date' => '',
    'location' => '',
    'category' => '',
    'price' => '',
    'capacity' => '',
    'accessible' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $validation = validate_event_input($_POST);
    $errors = $validation['errors'];
    foreach (['title', 'description', 'event_date', 'location', 'category', 'price', 'capacity'] as $field) {
        $formValues[$field] = form_string($_POST, $field);
    }
    $formValues['accessible'] = isset($_POST['accessible']);

    if ($errors === []) {
        $eventModel->create($validation['data'], (int) $_SESSION['user_id']);
        flash('Мероприятие добавлено в каталог.');
        redirect('/views/admin/events.php');
    }
}

$pageTitle = 'Новое мероприятие — Eventora';
$formHeading = 'Добавить мероприятие';
$formAction = '/views/admin/add_event.php';
$submitLabel = 'Добавить мероприятие';
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/event_form.php';
require __DIR__ . '/../layouts/footer.php';
