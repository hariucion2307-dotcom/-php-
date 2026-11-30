
<?php
/**
 * Страница авторизации пользователя Eventora.
 *
 * Предоставляет форму для входа в аккаунт.
 *
 * @package Eventora
 */

$pageTitle = 'Вход';
$old = $old ?? [];
$errors = $errors ?? [];
?>

<div class="container">
    <div class="auth-form">

        <div class="auth-header">
            <h1>Вход в аккаунт</h1>
            <p>Добро пожаловать обратно в Eventora!</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" data-validate>
            <?= csrfField() ?>

            <div class="form-group">
                <label for="email">Электронная почта</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Введите вашу почту"
                    value="<?= e($old['email'] ?? '') ?>"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Пароль</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Введите пароль"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit">
                Войти в аккаунт
            </button>

        </form>

        <div class="auth-footer">
            <p>
                Нет аккаунта?
                <a href="register.php">Зарегистрироваться</a>
            </p>
        </div>

    </div>
</div>

