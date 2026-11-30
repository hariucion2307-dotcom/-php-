
<?php

/**
 * Вспомогательные функции приложения Eventora.
 *
 * Содержит общие функции для работы с пользователями,
 * проверки авторизации и безопасного вывода данных.
 *
 * @package Eventora
 */

/**
 * Получает данные текущего авторизованного пользователя.
 *
 * Информация извлекается из переменных сессии.
 *
 * @return array|null Данные пользователя или null, если пользователь не авторизован.
 */
function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'role' => $_SESSION['user_role'] ?? 'user'
    ];
}

/**
 * Проверяет, авторизован ли пользователь.
 *
 * @return bool true, если пользователь авторизован, иначе false.
 */
function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Защищает текст от HTML-вставок и XSS-атак.
 *
 * Преобразует специальные HTML-символы в безопасные сущности.
 *
 * @param string|null $value Исходный текст.
 * @return string Безопасный HTML-текст.
 */
function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * Подсчитывает символы UTF-8 без зависимости от расширения mbstring.
 *
 * @param string $value Строка для подсчёта.
 * @return int Количество символов, либо длина в байтах для некорректного UTF-8.
 */
function utf8Length(string $value): int
{
    $length = preg_match_all('/./us', $value);

    return $length === false ? strlen($value) : $length;
}

