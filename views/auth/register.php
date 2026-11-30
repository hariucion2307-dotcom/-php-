<?php

/**
 * Форма регистрации пользователей Eventora.
 *
 * @package Eventora
 */

?>

<h1>Регистрация в Eventora</h1>

<?php if (!empty($message)): ?>
    <p><?= e($message) ?></p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $error): ?>
        <p><?= e($error) ?></p>
    <?php endforeach; ?>
<?php endif; ?>

<form method="POST" action="register.php" data-validate>
    <?= csrfField() ?>

    <label for="name">Имя:</label>
    <input
        type="text"
        id="name"
        name="name"
        value="<?= e($old['name'] ?? '') ?>"
        minlength="2"
        maxlength="100"
        required
    >

    <br><br>

    <label for="email">Email:</label>
    <input
        type="email"
        id="email"
        name="email"
        value="<?= e($old['email'] ?? '') ?>"
        maxlength="200"
        required
    >

    <br><br>

    <label for="password">Пароль:</label>
    <input
        type="password"
        id="password"
        name="password"
        minlength="8"
        maxlength="72"
        required
    >

    <br><br>

    <label for="confirm_password">Повторите пароль:</label>
    <input
        type="password"
        id="confirm_password"
        name="confirm_password"
        minlength="8"
        maxlength="72"
        required
    >

    <br><br>

    <label for="captcha-answer">
        Проверка: сколько будет <?= e((string) $captchaChallenge['left']) ?>
        + <?= e((string) $captchaChallenge['right']) ?>?
    </label>
    <input
        type="number"
        id="captcha-answer"
        name="captcha_answer"
        min="2"
        max="18"
        step="1"
        inputmode="numeric"
        autocomplete="off"
        required
    >

    <br><br>

    <button type="submit">Зарегистрироваться</button>

</form>

<p>
    Уже есть аккаунт?
    <a href="login.php">Войти</a>
</p>


