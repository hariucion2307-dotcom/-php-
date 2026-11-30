<?php

/**
 * Защищённые страницы личного кабинета пользователя.
 *
 * @package Eventora
 */

require_once __DIR__ . '/init.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$page = $_GET['page'] ?? 'profile';
if ($page !== 'profile') {
    http_response_code(404);
    $pageTitle = 'Страница не найдена';
    require_once __DIR__ . '/views/layouts/header.php';
    echo '<div class="container"><h1>Страница не найдена</h1></div>';
    require_once __DIR__ . '/views/layouts/footer.php';
    exit;
}

$userModel = new User($pdo);
$user = $userModel->getById((int) $_SESSION['user_id']);
if (!$user) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$errors = [];
$success = '';
$old = ['name' => $user['name'], 'email' => $user['email']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrfToken();

    $old = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? '')
    ];

    if (utf8Length($old['name']) < 2 || utf8Length($old['name']) > 100) {
        $errors[] = 'Имя должно содержать от 2 до 100 символов.';
    }

    if (
        !filter_var($old['email'], FILTER_VALIDATE_EMAIL) ||
        strlen($old['email']) > 200
    ) {
        $errors[] = 'Введите корректный email длиной не более 200 символов.';
    }

    $existingUser = $old['email'] !== '' ? $userModel->getByEmail($old['email']) : false;
    if ($existingUser && (int) $existingUser['id'] !== (int) $user['id']) {
        $errors[] = 'Пользователь с таким email уже существует.';
    }

    if (!$errors) {
        try {
            $userModel->updateProfile(
                (int) $user['id'],
                $old['name'],
                $old['email']
            );
            $_SESSION['user_name'] = $old['name'];
            $_SESSION['user_email'] = $old['email'];
            $user = $userModel->getById((int) $user['id']);
            $success = 'Данные профиля обновлены.';
        } catch (PDOException $e) {
            error_log('Profile update error: ' . $e->getMessage());
            $errors[] = 'Не удалось сохранить профиль. Проверьте email и попробуйте снова.';
        }
    }
}

$pageTitle = 'Мой профиль';
require_once __DIR__ . '/views/layouts/header.php';
require_once __DIR__ . '/views/user/profile.php';
require_once __DIR__ . '/views/layouts/footer.php';
