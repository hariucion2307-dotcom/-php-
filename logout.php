
<?php

/**
 * Выход пользователя из аккаунта Eventora.
 *
 * Завершает пользовательскую сессию
 * и перенаправляет на главную страницу.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

requireValidCsrfToken();
$authController = new AuthController(new User($pdo));
$authController->logout();
header('Location: index.php');
exit;

