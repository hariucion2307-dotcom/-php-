<?php
require_once __DIR__ . '/app/bootstrap.php';
if (isset($_SESSION['user_id'])) {
    redirect('/dashboard.php');
}
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    if (!verify_captcha_answer($_POST)) {
        $error = 'Неверный ответ на проверочный вопрос.';
    } else {
        $email = strtolower(form_string($_POST, 'email'));
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? $userModel->findByEmail($email) : null;

        if ($user !== null && password_verify($password, (string) $user['password_hash'])) {
            if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
                $statement = $pdo->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
                $statement->execute([
                    'hash' => password_hash($password, PASSWORD_DEFAULT),
                    'id' => $user['id'],
                ]);
            }

            session_regenerate_id(true);
            unset($_SESSION['csrf_token']);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = (string) $user['name'];
            $_SESSION['user_role'] = (string) $user['role'];
            flash('Вы вошли в Eventora. Хорошего события!');
            redirect('/dashboard.php');
        }
        $error = 'Неверный email или пароль.';
    }
}

$captchaQuestion = captcha_question();
$pageTitle = 'Вход — Eventora';
require __DIR__ . '/views/layouts/header.php';
?>

<section class="auth-wrap">
    <div class="form-card">
        <span class="eyebrow">С возвращением</span>
        <h1>Войти в аккаунт</h1>
        <p class="muted">Твои билеты и планы ждут тебя.</p>
        <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="/login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" value="<?= e($email) ?>" required></div>
            <div class="field"><label for="password">Пароль</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
            <div class="field"><label for="captcha_answer"><?= e($captchaQuestion) ?> = ?</label><input id="captcha_answer" name="captcha_answer" type="number" min="2" max="18" inputmode="numeric" required></div>
            <button class="button" type="submit">Войти</button>
        </form>
        <p class="muted"><a href="/forgot_password.php">Забыли пароль?</a></p>
        <p class="muted">Нет аккаунта? <a href="/register.php">Зарегистрироваться</a></p>
    </div>
</section>
<?php require __DIR__ . '/views/layouts/footer.php'; ?>
