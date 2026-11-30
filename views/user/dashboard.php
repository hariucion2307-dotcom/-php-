
<?php
/**
 * Главная страница личного кабинета пользователя.
 *
 * Отображает приветствие и основные разделы
 * личного кабинета на платформе Eventora.
 *
 * @package Eventora
 */

$pageTitle = 'Личный кабинет';

$user = $user ?? currentUser();
$events = $events ?? [];
?>

<div class="container">

    <section class="user-dashboard">

        <h1>Личный кабинет</h1>

        <p>
            Добро пожаловать,
            <strong><?= e($user['name'] ?? 'Пользователь') ?></strong>!
        </p>

        <p>
            Здесь вы можете управлять своим аккаунтом
            и просматривать бронирования.
        </p>

        <div class="dashboard-menu">

            <div class="dashboard-card">
                <h2>Мои бронирования</h2>

                <p>
                    Просматривайте информацию о забронированных билетах.
                </p>

                <a href="my_bookings.php">
                    Посмотреть бронирования
                </a>
            </div>

            <div class="dashboard-card">
                <h2>Мой профиль</h2>

                <p>
                    Просматривайте и изменяйте личную информацию.
                </p>

                <a href="user.php?page=profile">
                    Открыть профиль
                </a>
            </div>

            <div class="dashboard-card">
                <h2>Мероприятия</h2>

                <p>
                    Найдите интересные мероприятия на Eventora.
                </p>

                <a href="events.php">
                    Посмотреть мероприятия
                </a>
            </div>

        </div>

        <section class="dashboard-recommendations">
            <h2>Ближайшие мероприятия</h2>
            <p>Посмотрите, что скоро пройдет в Eventora.</p>

            <?php if ($events): ?>
                <div class="dashboard-events">
                    <?php foreach ($events as $event): ?>
                        <?php
                        $image = $event['image'] ?: 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80';
                        ?>
                        <article class="event-card dashboard-event-card">
                            <img
                                src="<?= e($image) ?>"
                                alt="<?= e($event['title']) ?>"
                                width="600"
                                height="160"
                                loading="lazy"
                                decoding="async"
                            >
                            <div class="event-content">
                                <h3><?= e($event['title']) ?></h3>
                                <p><?= e($event['event_date']) ?></p>
                                <p><?= e($event['location']) ?></p>
                                <a href="event.php?id=<?= e($event['id']) ?>">Подробнее</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Пока нет опубликованных мероприятий.</p>
            <?php endif; ?>
        </section>

    </section>

</div>

