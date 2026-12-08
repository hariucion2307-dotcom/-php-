<?php
require_once __DIR__ . '/app/bootstrap.php';

header('Referrer-Policy: no-referrer');

$token = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? form_string($_POST, 'token')
    : form_string($_GET, 'token');
$tokenIsValid = $passwordResetModel->isValid($token);
$errors = [];
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmation = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (!verify_captcha_answer($_POST)) {
        $errors[] = 'Неверный ответ на проверочный вопрос.';
    }
    if (strlen($password) < 10 || strlen($password) > 72) {
        $errors[] = 'Пароль должен содержать от 10 до 72 символов.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Пароли не совпадают.';
    }

    if ($errors === []) {
        if ($passwordResetModel->resetPassword($token, password_hash($password, PASSWORD_DEFAULT))) {
            flash('Пароль изменён. Теперь войдите с новым паролем.');
            redirect('/login.php');
        }
        $errors[] = 'Ссылка недействительна или срок её действия истёк. Запросите новую ссылку.';
    }
} elseif (!$tokenIsValid) {
    $errors[] = 'Ссылка недействительна или срок её действия истёк. Запросите новую ссылку.';
}

$captchaQuestion = captcha_question();
$pageTitle = 'Новый пароль — Eventora';
require __DIR__ . '/views/layouts/header.php';
?>

<section class="auth-wrap">
    <div class="form-card">
        <span class="eyebrow">Новый пароль</span>
        <h1>Создайте пароль</h1>
        <?php if ($errors !== []): ?>
            <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
        <?php if ($tokenIsValid): ?>
            <form method="post" action="/reset_password.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="token" value="<?= e($token) ?>">
                <div class="field">
                    <label for="password">Новый пароль</label>
                    <input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
                </div>
                <div class="field">
                    <label for="confirm_password">Повторите пароль</label>
                    <input id="confirm_password" name="confirm_password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
                </div>
                <div class="field">
                    <label for="captcha_answer"><?= e($captchaQuestion) ?> = ?</label>
                    <input id="captcha_answer" name="captcha_answer" type="number" min="2" max="18" inputmode="numeric" required>
                </div>
                <button class="button" type="submit">Сохранить новый пароль</button>
            </form>
        <?php endif; ?>
        <p class="muted"><a href="/login.php">Вернуться ко входу</a></p>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
