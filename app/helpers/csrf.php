
<?php

/**
 * Защита форм Eventora от CSRF-атак.
 *
 * Создаёт и проверяет специальные токены безопасности,
 * которые используются при отправке POST-запросов.
 *
 * @package Eventora
 */

/**
 * Создаёт CSRF-токен или возвращает существующий.
 *
 * @return string CSRF-токен.
 */
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Возвращает HTML-поле с CSRF-токеном.
 *
 * Используется внутри HTML-форм.
 *
 * @return string HTML-код скрытого поля.
 */
function csrfField(): string
{
    $token = htmlspecialchars(
        generateCsrfToken(),
        ENT_QUOTES,
        'UTF-8'
    );

    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Проверяет CSRF-токен из отправленной формы.
 *
 * @return bool true, если токен действителен.
 */
function verifyCsrfToken(): bool
{
    if (
        !isset($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token'])
    ) {
        return false;
    }

    return hash_equals(
        $_SESSION['csrf_token'],
        (string) $_POST['csrf_token']
    );
}

/**
 * Запрещает выполнение запроса с неправильным CSRF-токеном.
 *
 * @return void
 */
function requireValidCsrfToken(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    if (!verifyCsrfToken()) {
        http_response_code(403);

        die('Ошибка безопасности. Обновите страницу и попробуйте снова.');
    }
}
