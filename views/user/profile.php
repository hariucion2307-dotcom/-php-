
<?php
/**
 * Страница профиля пользователя Eventora.
 *
 * Позволяет просматривать и изменять личные данные
 * авторизованного пользователя.
 *
 * @package Eventora
 */

$pageTitle = 'Мой профиль';

$user = $user ?? currentUser();
$old = $old ?? $user;
?>

<div class="container">

    <section class="user-profile">

        <h1>Мой профиль</h1>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success-message">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" data-validate>
            <?= csrfField() ?>

            <div class="form-group">
                <label for="name">Имя</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= e($old['name'] ?? '') ?>"
                    maxlength="100"
                    minlength="2"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Электронная почта</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($old['email'] ?? '') ?>"
                    maxlength="200"
                    required
                >
            </div>

            <button type="submit">
                Сохранить изменения
            </button>

        </form>

        <div class="profile-information">

            <p>
                <strong>ID пользователя:</strong>
                <?= e($user['id'] ?? '') ?>
            </p>

            <p>
                <strong>Роль:</strong>
                <?= e($user['role'] ?? 'user') ?>
            </p>

        </div>

    </section>

</div>

