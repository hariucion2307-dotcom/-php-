<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $bookingId = form_string($_POST, 'cancel_id');
    if (!ctype_digit($bookingId) || (int) $bookingId < 1) {
        flash('Некорректный номер бронирования.', 'error');
    } else {
        try {
            $bookingModel->cancel((int) $bookingId);
            flash('Бронирование отменено, билеты возвращены в продажу.');
        } catch (DomainException $exception) {
            flash($exception->getMessage(), 'error');
        }
    }
    redirect('/views/admin/bookings.php');
}

$bookings = $bookingModel->all();
$pageTitle = 'Бронирования — Eventora';
require __DIR__ . '/../layouts/header.php';
?>

<section>
    <span class="eyebrow">Администрирование</span>
    <h1>Бронирования</h1>
    <p class="muted">Все заказы пользователей. Отмена подтверждённого заказа возвращает билеты в доступный остаток.</p>
    <p><a href="/views/admin/index.php">← Панель администратора</a></p>

    <?php if ($bookings !== []): ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Пользователь</th><th>Мероприятие</th><th>Дата заказа</th><th>Билеты</th><th>Сумма</th><th>Статус</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= e($booking['user_name']) ?><br><span class="muted"><?= e($booking['user_email']) ?></span></td>
                        <td><?= e($booking['title']) ?><br><span class="muted"><?= e(format_event_date((string) $booking['event_date'])) ?></span></td>
                        <td><?= e(format_event_date((string) $booking['booking_date'])) ?></td>
                        <td><?= (int) $booking['quantity'] ?></td>
                        <td><?= e(number_format((float) $booking['total_price'], 2)) ?> MDL</td>
                        <td><?= $booking['status'] === 'confirmed' ? 'Подтверждено' : 'Отменено' ?></td>
                        <td>
                            <?php if ($booking['status'] === 'confirmed'): ?>
                                <form method="post" action="/views/admin/bookings.php" class="inline-form">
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
        <div class="empty-state"><p>Бронирований пока нет.</p></div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
