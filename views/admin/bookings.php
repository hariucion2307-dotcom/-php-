
<?php

/**
 * Страница управления бронированиями.
 *
 * Отображает список бронирований пользователей
 * на мероприятия платформы Eventora.
 *
 * @package Eventora
 */

$pageTitle = 'Управление бронированиями';

/**
 * Получаем список бронирований.
 *
 * @var array $bookings
 */
$bookings = $bookings ?? [];

?>

<div class="container">
    <div class="admin-bookings">

        <div class="page-header">
            <h1>Управление бронированиями</h1>

            <p>
                Просмотр и управление бронированиями
                пользователей платформы Eventora.
            </p>
        </div>

        <?php if (!empty($message)): ?><div class="success-message"><?= e($message) ?></div><?php endif; ?>
        <?php if (!empty($errors)): ?><div class="error-message"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>

        <div class="admin-card">

            <div class="admin-card-header">
                <h2>Список бронирований</h2>

                <span class="booking-count">
                    Всего: <?= count($bookings) ?>
                </span>
            </div>

            <?php if (!empty($bookings)): ?>

                <div class="table-responsive">

                    <table class="admin-table">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Пользователь</th>
                                <th>Мероприятие</th>
                                <th>Количество билетов</th>
                                <th>Дата бронирования</th>
                                <th>Статус</th>
                                <th>Действия</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($bookings as $booking): ?>

                                <tr>
                                    <td>
                                        <?= e($booking['id'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= e($booking['user_name'] ?? $booking['user_id'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= e($booking['event_title'] ?? $booking['event_id'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= e($booking['quantity'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= e($booking['booking_date'] ?? '') ?>
                                    </td>
                                    <td><?= e($booking['status'] ?? '') ?></td>
                                    <td>
                                        <form method="POST" style="display:inline">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="id" value="<?= e($booking['id']) ?>">
                                            <select name="status">
                                                <?php foreach (['pending','confirmed','cancelled'] as $status): ?>
                                                    <option value="<?= $status ?>" <?= ($booking['status'] ?? '') === $status ? 'selected' : '' ?>><?= $status ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit">Сохранить</button>
                                        </form>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Удалить бронирование?')">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= e($booking['id']) ?>">
                                            <button type="submit" class="btn-danger">Удалить</button>
                                        </form>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-state">

                    <h3>Бронирований пока нет</h3>

                    <p>
                        Когда пользователи начнут бронировать
                        билеты на мероприятия, информация
                        появится здесь.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>
</div>

