
<?php

/**
 * Навигационное меню приложения Eventora.
 *
 * Отображает ссылки в зависимости от статуса
 * авторизации и роли пользователя.
 *
 * @package Eventora
 */
?>

<nav class="navigation">
    <a href="index.php">Главная</a>
    <a href="events.php">Мероприятия</a>

    <?php if (isLoggedIn()): ?>

        <a href="dashboard.php">Личный кабинет</a>
        <a href="my_bookings.php">Мои бронирования</a>

        <?php if (isAdmin()): ?>
            <a href="admin.php">Администрирование</a>
        <?php endif; ?>

        <form method="POST" action="logout.php" class="logout-form">
            <?= csrfField() ?>
            <button type="submit" class="logout-button">Выход</button>
        </form>

    <?php else: ?>

        <a href="login.php">Войти</a>
        <a href="register.php">Регистрация</a>

    <?php endif; ?>
</nav>
