<?php
require_once __DIR__ . '/../../app/bootstrap.php';
require_admin();

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token();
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
            $userModel->create($name, $email, password_hash($password, PASSWORD_DEFAULT), 'admin');
            flash('Учётная запись администратора создана.');
            redirect('/views/admin/index.php');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23505') {
                $errors[] = 'Аккаунт с таким email уже существует.';
            } else {
                throw $exception;
            }
        }
    }
}

$pageTitle = 'Создать администратора — Eventora';
require __DIR__ . '/../layouts/header.php';
?>

<section class="auth-wrap">
    <div class="form-card">
        <span class="eyebrow">Роли и доступ</span>
        <h1>Новый администратор</h1>
        <p class="muted">Администратор сможет управлять мероприятиями, бронированиями и учётными записями.</p>
        <?php if ($errors !== []): ?><ul class="error-list"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <form method="post" action="/views/admin/create_admin.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="field"><label for="name">Имя</label><input id="name" name="name" type="text" maxlength="100" value="<?= e($name) ?>" required></div>
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="254" value="<?= e($email) ?>" required></div>
            <div class="field"><label for="password">Временный пароль</label><input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
            <div class="field"><label for="confirm_password">Повторите пароль</label><input id="confirm_password" name="confirm_password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
            <div class="button-row"><button class="button" type="submit">Создать администратора</button><a class="button button-secondary" href="/views/admin/index.php">Отмена</a></div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
