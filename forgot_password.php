<?php
require_once __DIR__ . '/app/bootstrap.php';

if (isset($_SESSION['user_id'])) {
    redirect('/dashboard.php');
}

$errors = [];
$message = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    $email = strtolower(form_string($_POST, 'email'));

    if (!verify_captcha_answer($_POST)) {
        $errors[] = 'Неверный ответ на проверочный вопрос.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors[] = 'Укажите корректный email.';
    } elseif (($configurationError = $passwordResetMailer->configurationError()) !== null) {
        $errors[] = $configurationError;
    } else {
        $token = $passwordResetModel->issueForEmail($email);
        if ($token !== null) {
            try {
                $passwordResetMailer->sendResetLink($email, $token);
            } catch (Symfony\Component\Mailer\Exception\TransportExceptionInterface | InvalidArgumentException $exception) {
                $passwordResetModel->revoke($token);
                error_log('Eventora password reset email failed: ' . get_class($exception));
            }
        }

        $message = 'Если аккаунт с таким email существует, на него отправлена ссылка для смены пароля. Проверьте также папку «Спам».';
    }
}

$captchaQuestion = captcha_question();
$pageTitle = 'Восстановление пароля — Eventora';
require __DIR__ . '/views/layouts/header.php';
?>

<section class="auth-wrap">
    <div class="form-card">
        <span class="eyebrow">Восстановление доступа</span>
        <h1>Забыли пароль?</h1>
        <p class="muted">Укажите email, привязанный к аккаунту. Мы отправим одноразовую ссылку для создания нового пароля.</p>
        <?php if ($errors !== []): ?>
            <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
        <?php if ($message !== ''): ?><div class="alert" role="status"><?= e($message) ?></div><?php endif; ?>
        <form method="post" action="/forgot_password.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" maxlength="254" autocomplete="email" value="<?= e($email) ?>" required>
            </div>
            <div class="field">
                <label for="captcha_answer"><?= e($captchaQuestion) ?> = ?</label>
                <input id="captcha_answer" name="captcha_answer" type="number" min="2" max="18" inputmode="numeric" required>
            </div>
            <button class="button" type="submit">Отправить ссылку</button>
        </form>
        <p class="muted"><a href="/login.php">Вернуться ко входу</a></p>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
