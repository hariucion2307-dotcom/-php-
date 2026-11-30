<?php

/**
 * Страница авторизации пользователей Eventora.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

$userModel = new User($pdo);
$authController = new AuthController($userModel);
$errors = [];
$old = [];

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();
    $old = ['email' => trim($_POST['email'] ?? '')];
    $result = $authController->login($_POST);

    if ($result['success']) {
        $target = $result['role'] === 'admin' ? 'admin.php' : 'dashboard.php';
        header('Location: ' . $target);
        exit;
    }

    $errors = [$result['message'] ?? 'Не удалось выполнить вход.'];
}

$pageTitle = 'Вход';
require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/views/auth/login.php';
require_once __DIR__ . '/views/layouts/footer.php';


