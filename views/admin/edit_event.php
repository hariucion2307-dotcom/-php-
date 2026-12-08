<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

$eventId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($eventId === false || $eventId === null || $eventId < 1) {
    redirect('/views/admin/events.php');
}
$event = $eventModel->find($eventId);
if ($event === null) {
    flash('Мероприятие не найдено.', 'error');
    redirect('/views/admin/events.php');
}

$localDate = (new DateTimeImmutable((string) $event['event_date']))
    ->setTimezone(new DateTimeZone('Europe/Chisinau'))
    ->format('Y-m-d\TH:i');
$formValues = [
    'title' => (string) $event['title'],
    'description' => (string) $event['description'],
    'event_date' => $localDate,
    'location' => (string) $event['location'],
    'category' => (string) $event['category'],
    'price' => (string) $event['price'],
    'capacity' => (string) $event['capacity'],
    'accessible' => (bool) $event['accessible'],
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $validation = validate_event_input($_POST);
    $errors = $validation['errors'];
    foreach (['title', 'description', 'event_date', 'location', 'category', 'price', 'capacity'] as $field) {
        $formValues[$field] = form_string($_POST, $field);
    }
    $formValues['accessible'] = isset($_POST['accessible']);

    if ($errors === []) {
        try {
            $eventModel->update($eventId, $validation['data']);
            flash('Изменения мероприятия сохранены.');
            redirect('/views/admin/events.php');
        } catch (DomainException $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$pageTitle = 'Редактировать мероприятие — Eventora';
$formHeading = 'Редактировать мероприятие';
$formAction = '/views/admin/edit_event.php?id=' . $eventId;
$submitLabel = 'Сохранить изменения';
require __DIR__ . '/../layouts/header.php';
require __DIR__ . '/event_form.php';
require __DIR__ . '/../layouts/footer.php';
