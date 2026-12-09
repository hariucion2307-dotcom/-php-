<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $eventId = form_string($_POST, 'delete_id');
    if (!ctype_digit($eventId) || (int) $eventId < 1) {
        flash('Некорректный номер мероприятия.', 'error');
    } else {
        try {
            if ($eventModel->delete((int) $eventId)) {
                flash('Мероприятие удалено.');
            } else {
                flash('Мероприятие не найдено.', 'error');
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23503') {
                flash('Нельзя удалить мероприятие, для которого уже есть история бронирований.', 'error');
            } else {
                throw $exception;
            }
        }
    }
    redirect('/views/admin/events.php');
}

$events = $eventModel->all();
$pageTitle = 'Управление мероприятиями — Eventora';
require __DIR__ . '/../layouts/header.php';
?>

<section>
    <span class="eyebrow">Администрирование</span>
    <div class="section-heading">
        <div><h1>Мероприятия</h1><p>Просмотр, добавление, редактирование и удаление.</p></div>
        <a class="button" href="/views/admin/add_event.php">+ Добавить мероприятие</a>
    </div>
    <p><a href="/views/admin/index.php">← Панель администратора</a></p>

    <?php if ($events !== []): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Название</th><th>Дата</th><th>Категория</th><th>Цена</th><th>Места</th><th>Действия</th></tr></thead>
                <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><strong><?= e($event['title']) ?></strong><br><span class="muted"><?= e($event['location']) ?></span></td>
                        <td><?= e(format_event_date((string) $event['event_date'])) ?></td>
                        <td><?= e($event['category']) ?></td>
                        <td><?= e(number_format((float) $event['price'], 2)) ?> MDL</td>
                        <td><?= (int) $event['available_tickets'] ?> / <?= (int) $event['capacity'] ?></td>
                        <td>
                            <div class="button-row">
                                <a class="button button-secondary button-small" href="/views/admin/edit_event.php?id=<?= (int) $event['id'] ?>">Изменить</a>
                                <form method="post" action="/views/admin/events.php" class="inline-form" onsubmit="return confirm('Удалить это мероприятие?')">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="delete_id" value="<?= (int) $event['id'] ?>">
                                    <button class="button button-danger button-small" type="submit">Удалить</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state"><p>Событий пока нет.</p><a class="button" href="/views/admin/add_event.php">Добавить первое</a></div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
