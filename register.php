<?php
require_once __DIR__ . '/app/bootstrap.php';

if (isset($_SESSION['user_id'])) {
    redirect('/dashboard.php');
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
    if (!verify_captcha_answer($_POST)) {
        $errors[] = 'Неверный ответ на проверочный вопрос.';
    }
    $name = form_string($_POST, 'name');
    $email = strtolower(form_string($_POST, 'email'));
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $confirmation = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (text_length($name) < 2 || text_length($name) > 100) {
        $errors[] = 'Имя должно содержать от 2 до 100 символов.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors[] = 'Укажите корректный email.';
    }
    if (strlen($password) < 10 || strlen($password) > 72) {
        $errors[] = 'Пароль должен содержать от 10 до 72 символов.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Пароли не совпадают.';
    }

    if ($errors === []) {
        try {
            $userModel->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
            flash('Регистрация завершена. Теперь войдите в аккаунт.');
            redirect('/login.php');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23505') {
                $errors[] = 'Аккаунт с таким email уже существует.';
            } else {
                throw $exception;
            }
        }
    }
}

$captchaQuestion = captcha_question();
$pageTitle = 'Регистрация — Eventora';
require __DIR__ . '/views/layouts/header.php';
?>

<section class="auth-wrap">
    <div class="form-card">
        <span class="eyebrow">Добро пожаловать</span>
        <h1>Создай аккаунт</h1>
        <p class="muted">Бронируй билеты и держи все планы под рукой.</p>
        <?php if ($errors !== []): ?>
            <ul class="error-list"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
        <form method="post" action="/register.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="field"><label for="name">Имя</label><input id="name" name="name" type="text" maxlength="100" autocomplete="name" value="<?= e($name) ?>" required></div>
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="254" autocomplete="email" value="<?= e($email) ?>" required></div>
            <div class="field"><label for="password">Пароль</label><input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required><small class="muted">Не менее 10 символов.</small></div>
            <div class="field"><label for="confirm_password">Повторите пароль</label><input id="confirm_password" name="confirm_password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
            <div class="field"><label for="captcha_answer"><?= e($captchaQuestion) ?> = ?</label><input id="captcha_answer" name="captcha_answer" type="number" min="2" max="18" inputmode="numeric" required></div>
            <button class="button" type="submit">Зарегистрироваться</button>
        </form>
        <p class="muted">Уже есть аккаунт? <a href="/login.php">Войти</a></p>
    </div>
</section>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>
