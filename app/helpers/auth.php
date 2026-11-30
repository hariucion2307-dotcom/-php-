
<?php

/**
 * Проверяет, является ли пользователь администратором.
 *
 * @return bool
 */
function isAdmin(): bool
{
    $user = currentUser();

    return $user !== null && ($user['role'] ?? '') === 'admin';
}


