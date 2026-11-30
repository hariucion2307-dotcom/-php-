<?php

/**
 * Инициализация приложения Eventora.
 *
 * Запускает сессию и подключает базу данных,
 * модели, вспомогательные функции и контроллеры.
 *
 * @package Eventora
 */

// Configure cookies before starting the session.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Подключение базы данных.
require_once __DIR__ . '/app/config/database.php';

// Подключение вспомогательных функций.
// Подключение вспомогательных функций.
require_once __DIR__ . '/app/helpers/functions.php';
require_once __DIR__ . '/app/helpers/auth.php';
require_once __DIR__ . '/app/helpers/csrf.php';
require_once __DIR__ . '/app/helpers/captcha.php';

// Подключение моделей.
require_once __DIR__ . '/app/models/User.php';
require_once __DIR__ . '/app/models/Event.php';
require_once __DIR__ . '/app/models/Category.php';
require_once __DIR__ . '/app/models/Booking.php';
require_once __DIR__ . '/app/models/Ticket.php';

// Подключение контроллеров.
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/EventController.php';
require_once __DIR__ . '/app/controllers/BookingController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';



