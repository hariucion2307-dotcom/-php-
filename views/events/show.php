
<?php
/**
 * Страница подробной информации о мероприятии.
 *
 * Отображает данные выбранного мероприятия
 * и предоставляет возможность его бронирования.
 *
 * @package Eventora
 */

$pageTitle = $event['title'] ?? 'Мероприятие';
?>

<div class="container">

    <section class="event-details">

        <?php if (!empty($event)): ?>
            <?php $image = $event['image'] ?: 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80'; ?>
            <img class="event-detail-image" src="<?= e($image) ?>" alt="<?= e($event['title']) ?>" decoding="async">

            <h1><?= e($event['title']) ?></h1>

            <div class="event-description">
                <h2>Описание мероприятия</h2>
                <p><?= nl2br(e($event['description'])) ?></p>
            </div>

            <div class="event-information">

                <p>
                    <strong>Дата:</strong>
                    <?= e($event['event_date']) ?>
                </p>

                <p>
                    <strong>Место проведения:</strong>
                    <?= e($event['location']) ?>
                </p>

                <p>
                    <strong>Стоимость билета:</strong>
                    <?= e($event['price']) ?>
                </p>

                <p>
                    <strong>Доступные билеты:</strong>
                    <?= e($event['available_tickets']) ?>
                </p>

            </div>

            <?php if ((int)$event['available_tickets'] > 0): ?>

                <section class="booking-form">

                    <h2>Забронировать билеты</h2>

                    <form method="POST" action="booking.php">
                        <?= csrfField() ?>

                        <input
                            type="hidden"
                            name="event_id"
                            value="<?= e($event['id']) ?>"
                        >

                        <div class="form-group">

                            <label for="quantity">
                                Количество билетов
                            </label>

                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                min="1"
                                max="<?= e($event['available_tickets']) ?>"
                                value="1"
                                required
                            >

                        </div>

                        <button type="submit">
                            Забронировать
                        </button>

                    </form>

                </section>

            <?php else: ?>

                <p>К сожалению, билеты закончились.</p>

            <?php endif; ?>

        <?php else: ?>

            <h1>Мероприятие не найдено</h1>

            <p>Запрашиваемое мероприятие не существует.</p>

        <?php endif; ?>

        <a href="events.php">
            Вернуться к мероприятиям
        </a>

    </section>

</div>

