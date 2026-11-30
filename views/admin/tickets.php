
<?php
/**
 * Страница управления билетами.
 *
 * Отображает информацию о билетах пользователей
 * на платформе Eventora.
 *
 * @package Eventora
 */

$pageTitle = 'Управление билетами';

$tickets = $tickets ?? [];
?>

<div class="container">
    <div class="admin-tickets">

        <h1>Управление билетами</h1>

        <p>Список всех билетов платформы Eventora.</p>

        <?php if (!empty($message)): ?><div class="success-message"><?= e($message) ?></div><?php endif; ?>
        <?php if (!empty($errors)): ?><div class="error-message"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>

        <?php if (!empty($tickets)): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ID бронирования</th>
                        <th>Код билета</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?= e($ticket['id']) ?></td>

                            <td><?= e($ticket['booking_id']) ?></td>

                            <td><?= e($ticket['ticket_code']) ?></td>

                            <td><?= e($ticket['status']) ?></td>

                            <td><?= e($ticket['created_at']) ?></td>
                            <td>
                                <form method="POST" style="display:inline">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="status">
                                    <input type="hidden" name="id" value="<?= e($ticket['id']) ?>">
                                    <select name="status">
                                        <?php foreach (['active','used','cancelled'] as $status): ?>
                                            <option value="<?= $status ?>" <?= $ticket['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Сохранить</button>
                                </form>
                                <form method="POST" style="display:inline" onsubmit="return confirm('Удалить билет?')">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($ticket['id']) ?>">
                                    <button type="submit" class="btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>Билеты пока отсутствуют.</p>

        <?php endif; ?>

    </div>
</div>
