
<?php

/**
 * Инициализация приложения Eventora.
 *
 * Подключает необходимые файлы,
 * запускает сессию и подключает базу данных.
 *
 * @package Eventora
 */

// Запускаем сессию пользователя.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Подключаем вспомогательные функции.
require_once __DIR__ . '/../helpers/functions.php';

// Подключаем функции авторизации.
require_once __DIR__ . '/../helpers/auth.php';

// Подключаем подключение к базе данных.
require_once __DIR__ . '/database.php';
