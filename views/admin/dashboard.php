
<?php

/**
 * Главная страница административной панели Eventora.
 *
 * Отображает статистику платформы и ссылки
 * на основные разделы управления.
 *
 * @package Eventora
 */

$pageTitle = 'Панель администратора';

/**
 * Получаем статистические данные платформы.
 *
 * @var int $totalUsers
 * @var int $totalEvents
 * @var int $totalBookings
 * @var int $totalCategories
 * @var int $totalTickets
 */

$totalUsers = $totalUsers ?? 0;
$totalEvents = $totalEvents ?? 0;
$totalBookings = $totalBookings ?? 0;
$totalCategories = $totalCategories ?? 0;
$totalTickets = $totalTickets ?? 0;

?>

<div class="container">

    <div class="admin-dashboard">

        <div class="page-header">

            <h1>Панель администратора</h1>

            <p>
                Добро пожаловать в административную панель Eventora!
                Здесь вы можете управлять работой платформы.
            </p>

        </div>


        <!-- Статистика платформы -->

        <section class="dashboard-statistics">

            <h2>Статистика платформы</h2>

            <div class="statistics-grid">

                <div class="statistic-card">
                    <h3>Пользователи</h3>
                    <p><?= e($totalUsers) ?></p>
                    <span>Зарегистрированные пользователи</span>
                </div>

                <div class="statistic-card">
                    <h3>Мероприятия</h3>
                    <p><?= e($totalEvents) ?></p>
                    <span>Всего мероприятий</span>
                </div>

                <div class="statistic-card">
                    <h3>Бронирования</h3>
                    <p><?= e($totalBookings) ?></p>
                    <span>Созданные бронирования</span>
                </div>

                <div class="statistic-card">
                    <h3>Категории</h3>
                    <p><?= e($totalCategories) ?></p>
                    <span>Категории мероприятий</span>
                </div>

                <div class="statistic-card">
                    <h3>Билеты</h3>
                    <p><?= e($totalTickets) ?></p>
                    <span>Всего билетов</span>
                </div>

            </div>

        </section>


        <!-- Разделы управления -->

        <section class="dashboard-management">

            <h2>Управление платформой</h2>

            <div class="management-grid">

                <a href="admin.php?page=users" class="management-card">
                    <h3>Пользователи</h3>
                    <p>Просмотр и управление аккаунтами пользователей.</p>
                </a>

                <a href="admin.php?page=events" class="management-card">
                    <h3>Мероприятия</h3>
                    <p>Просмотр и управление мероприятиями.</p>
                </a>

                <a href="admin.php?page=categories" class="management-card">
                    <h3>Категории</h3>
                    <p>Просмотр категорий мероприятий.</p>
                </a>

                <a href="admin.php?page=bookings" class="management-card">
                    <h3>Бронирования</h3>
                    <p>Просмотр бронирований пользователей.</p>
                </a>

                <a href="admin.php?page=tickets" class="management-card">
                    <h3>Билеты</h3>
                    <p>Управление билетами на мероприятия.</p>
                </a>

            </div>

        </section>

    </div>

</div>

