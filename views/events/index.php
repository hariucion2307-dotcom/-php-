<?php
/**
 * Главная страница мероприятий Eventora.
 *
 * Отображает список мероприятий, доступных пользователям.
 *
 * @package Eventora
 */

$pageTitle = 'Мероприятия';

$events = $events ?? [];
?>

<div class="container">

    <section class="events-page">

        <h1>Все мероприятия</h1>

        <p>
            Eventora — платформа для организации мероприятий и продажи билетов.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="GET" action="events.php">

            <input
                type="text"
                name="search"
                placeholder="Поиск мероприятий..."
                value="<?= e($_GET['search'] ?? '') ?>"
                maxlength="100"
            >

            <button type="submit">
                Найти
            </button>

            <select name="category_id">
                <option value="">Все категории</option>
                <?php foreach (($categories ?? []) as $category): ?>
                    <option value="<?= e($category['id']) ?>" <?= (string)($_GET['category_id'] ?? '') === (string)$category['id'] ? 'selected' : '' ?>>
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <div class="events-list">

            <?php if (!empty($events)): ?>

                <?php foreach ($events as $event): ?>

                    <article class="event-card">
                        <?php $image = $event['image'] ?: 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80'; ?>
                        <img
                            src="<?= e($image) ?>"
                            alt="<?= e($event['title']) ?>"
                            width="600"
                            height="220"
                            loading="lazy"
                            decoding="async"
                        >

                        <h2>
                            <?= e($event['title']) ?>
                        </h2>

                        <p>
                            <?= e($event['description']) ?>
                        </p>

                        <p>
                            <strong>Дата:</strong>
                            <?= e($event['event_date']) ?>
                        </p>

                        <p>
                            <strong>Место:</strong>
                            <?= e($event['location']) ?>
                        </p>

                        <p>
                            <strong>Цена:</strong>
                            <?= e($event['price']) ?>
                        </p>

                        <a href="event.php?id=<?= e($event['id']) ?>">
                            Подробнее
                        </a>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Пока нет доступных мероприятий.</p>

            <?php endif; ?>

        </div>

    </section>

</div>

