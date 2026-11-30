<?php

/**
 * CAPTCHA для формы регистрации Eventora.
 */

/**
 * Получает текущий арифметический CAPTCHA-вопрос или создаёт новый.
 *
 * @return array{left: int, right: int} Числа для проверочного примера.
 */
function registrationCaptchaChallenge(): array
{
    $challenge = $_SESSION['registration_captcha'] ?? null;

    if (
        !is_array($challenge) ||
        !isset($challenge['left'], $challenge['right']) ||
        !is_int($challenge['left']) ||
        !is_int($challenge['right']) ||
        $challenge['left'] < 1 ||
        $challenge['left'] > 9 ||
        $challenge['right'] < 1 ||
        $challenge['right'] > 9
    ) {
        $challenge = [
            'left' => random_int(1, 9),
            'right' => random_int(1, 9)
        ];
        $_SESSION['registration_captcha'] = $challenge;
    }

    return $challenge;
}

/**
 * Проверяет и использует ответ на CAPTCHA регистрации.
 *
 * @param mixed $answer Ответ пользователя.
 * @return bool true, если ответ верный.
 */
function verifyRegistrationCaptcha(mixed $answer): bool
{
    $challenge = $_SESSION['registration_captcha'] ?? null;
    unset($_SESSION['registration_captcha']);

    if (
        !is_array($challenge) ||
        !isset($challenge['left'], $challenge['right']) ||
        !is_int($challenge['left']) ||
        !is_int($challenge['right']) ||
        $challenge['left'] < 1 ||
        $challenge['left'] > 9 ||
        $challenge['right'] < 1 ||
        $challenge['right'] > 9 ||
        !is_scalar($answer)
    ) {
        return false;
    }

    $answer = trim((string) $answer);

    if (!preg_match('/\A\d{1,2}\z/', $answer)) {
        return false;
    }

    $expectedAnswer = (string) ($challenge['left'] + $challenge['right']);

    return hash_equals($expectedAnswer, $answer);
}
