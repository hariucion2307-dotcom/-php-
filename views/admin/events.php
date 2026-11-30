давай я тебе файл прислал 
<?php
/**
 * Страница управления мероприятиями.
 *
 * Отображает список мероприятий и предоставляет
 * администратору возможность редактировать и удалять их.
 *
 * @package Eventora
 */

$pageTitle = 'Управление мероприятиями';

$events = $events ?? [];
?>

<div class="container">
    <div class="admin-events">

        <h1>Управление мероприятиями</h1>

        <p>Просмотр и управление мероприятиями платформы Eventora.</p>

        <?php if (!empty($message)): ?><div class="success-message"><?= e($message) ?></div><?php endif; ?>
        <?php if (!empty($errors)): ?><div class="error-message"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>

        <a href="admin.php?page=event_create">
            Добавить мероприятие
        </a>

        <?php if (!empty($events)): ?>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Дата</th>
                        <th>Место проведения</th>
                        <th>Цена</th>
                        <th>Билеты</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?= e($event['id']) ?></td>

                            <td><?= e($event['title']) ?></td>

                            <td>
                                <?= e($event['event_date']) ?>
                            </td>

                            <td><?= e($event['location']) ?></td>

                            <td><?= e($event['price']) ?></td>

                            <td>
                                <?= e($event['available_tickets']) ?>
                            </td>

                            <td>
                                <a href="admin.php?page=event_edit&id=<?= e($event['id']) ?>">
                                    Редактировать
                                </a>

                                <form
                                    method="POST"
                                    action="admin.php?page=event_delete"
                                    onsubmit="return confirm('Вы действительно хотите удалить это мероприятие?');"
                                >
                                    <?= csrfField() ?>
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= e($event['id']) ?>"
                                    >

                                    <button type="submit">
                                        Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>

            <p>Мероприятия пока отсутствуют.</p>

        <?php endif; ?>

    </div>
</div> 