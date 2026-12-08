<?php
require_once __DIR__ . '/app/bootstrap.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $cancelId = form_string($_POST, 'cancel_id');

    try {
        if ($cancelId !== '') {
            if (!ctype_digit($cancelId) || (int) $cancelId < 1) {
                throw new DomainException('Некорректный номер бронирования.');
            }
            $bookingModel->cancel((int) $cancelId, (int) $_SESSION['user_id']);
            flash('Бронирование отменено, билеты снова доступны.');
        } else {
            $eventId = form_string($_POST, 'event_id');
            $quantity = form_string($_POST, 'quantity');
            if (!ctype_digit($eventId) || !ctype_digit($quantity)) {
                throw new DomainException('Выберите мероприятие и укажите количество билетов.');
            }
            $bookingModel->create((int) $_SESSION['user_id'], (int) $eventId, (int) $quantity);
            flash('Билеты забронированы. Найти детали можно в этом разделе.');
        }
    } catch (DomainException $exception) {
        flash($exception->getMessage(), 'error');
    }

    redirect('/bookings.php');
}

$bookings = $bookingModel->forUser((int) $_SESSION['user_id']);
$availableEvents = $eventModel->upcoming();
$availableEvents = array_values(array_filter(
    $availableEvents,
    static fn(array $event): bool => (int) $event['available_tickets'] > 0
));
$pageTitle = 'Мои билеты — Eventora';
require __DIR__ . '/views/layouts/header.php';
?>

<section>
    <span class="eyebrow">Твои планы</span>
    <h1>Мои бронирования</h1>
    <p class="muted">Забронируй до 20 билетов за раз. Отмена вернёт билеты в продажу.</p>

    <?php if ($availableEvents !== []): ?>
        <form class="form-card" method="post" action="/bookings.php">
            <h2>Забронировать билеты</h2>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="field">
                <label for="event_id">Мероприятие</label>
                <select id="event_id" name="event_id" required>
                    <option value="">Выберите мероприятие</option>
                    <?php foreach ($availableEvents as $event): ?>
                        <option value="<?= (int) $event['id'] ?>"><?= e($event['title']) ?> — <?= e(number_format((float) $event['price'], 2)) ?> MDL · <?= (int) $event['available_tickets'] ?> мест</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field"><label for="quantity">Количество билетов</label><input id="quantity" name="quantity" type="number" min="1" max="20" value="1" required></div>
            <button class="button" type="submit">Забронировать</button>
        </form>
    <?php else: ?>
        <div class="empty-state"><p>Сейчас нет доступных билетов. Загляни позже!</p></div>
    <?php endif; ?>

    <div class="section-heading"><div><h2>История бронирований</h2></div></div>
    <?php if ($bookings !== []): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Мероприятие</th><th>Когда</th><th>Билеты</th><th>Стоимость</th><th>Статус</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><a href="/event_details.php?id=<?= (int) $booking['event_id'] ?>"><?= e($booking['title']) ?></a><br><span class="muted"><?= e($booking['location']) ?></span></td>
                        <td><?= e(format_event_date((string) $booking['event_date'])) ?></td>
                        <td><?= (int) $booking['quantity'] ?></td>
                        <td><?= e(number_format((float) $booking['total_price'], 2)) ?> MDL</td>
                        <td><?= $booking['status'] === 'confirmed' ? 'Подтверждено' : 'Отменено' ?></td>
                        <td>
                            <?php if ($booking['status'] === 'confirmed'): ?>
                                <form method="post" action="/bookings.php" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="cancel_id" value="<?= (int) $booking['id'] ?>">
                                    <button class="button button-danger button-small" type="submit">Отменить</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state"><p>Пока нет бронирований. Найди событие по душе!</p><a class="button" href="/index.php">Смотреть мероприятия</a></div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
