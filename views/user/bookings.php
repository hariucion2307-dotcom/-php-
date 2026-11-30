
<?php
/**
 * Страница бронирований пользователя.
 *
 * Отображает список мероприятий, на которые
 * пользователь оформил бронирования.
 *
 * @package Eventora
 */

$pageTitle = 'Мои бронирования';

$bookings = $bookings ?? [];
?>

<div class="container">

    <section class="user-bookings">

        <?php if (!empty($flashSuccess)): ?><div class="success-message"><?= e($flashSuccess) ?></div><?php endif; ?>
        <?php if (!empty($flashError)): ?><div class="error-message"><?= e($flashError) ?></div><?php endif; ?>

        <h1>Мои бронирования</h1>

        <p>Здесь отображаются ваши бронирования на мероприятия Eventora.</p>

        <?php if (!empty($bookings)): ?>

            <table>
                <thead>
                    <tr>
                        <th>Номер</th>
                        <th>Мероприятие</th>
                        <th>Количество билетов</th>
                        <th>Дата бронирования</th>
                        <th>Статус</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= e($booking['id']) ?></td>

                            <td>
                                <?= e($booking['event_title'] ?? $booking['event_id']) ?>
                            </td>

                            <td><?= e($booking['quantity']) ?></td>

                            <td><?= e($booking['booking_date'] ?? '') ?></td>
                            <td><?= e($booking['status'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>У вас пока нет бронирований.</p>

            <a href="events.php">
                Посмотреть мероприятия
            </a>

        <?php endif; ?>

    </section>

</div>
