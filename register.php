
<?php

/**
 * Страница регистрации пользователей Eventora.
 *
 * Обрабатывает данные регистрационной формы
 * и передаёт их контроллеру AuthController.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

// Создание модели пользователей.
$userModel = new User($pdo);

// Создание контроллера авторизации.
$authController = new AuthController($userModel);

// Обработка результата регистрации.
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    $result = $authController->register($_POST);
}

$captchaChallenge = registrationCaptchaChallenge();

// Подготовка сообщений.
$errors = $result['errors'] ?? [];
$message = $result['message'] ?? '';
$old = [
    'name' => trim($_POST['name'] ?? ''),
    'email' => trim($_POST['email'] ?? '')
];

// Подключение представления.
$pageTitle = 'Регистрация';

require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/views/auth/register.php';
require_once __DIR__ . '/views/layouts/footer.php';

