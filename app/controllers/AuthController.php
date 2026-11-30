
<?php

/**
 * Контроллер AuthController.
 *
 * Отвечает за регистрацию, авторизацию и выход пользователей.
 * Управляет пользовательскими сессиями.
 */
class AuthController
{
    /**
     * Модель пользователей.
     *
     * @var User
     */
    private User $userModel;

    /**
     * Конструктор контроллера.
     *
     * @param User $userModel Модель пользователей.
     */
    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Регистрирует нового пользователя.
     *
     * @param array $data Данные регистрационной формы.
     * @return array Результат регистрации и список ошибок.
     */
    public function register(array $data): array
    {
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        $errors = [];

        if (!verifyRegistrationCaptcha($data['captcha_answer'] ?? null)) {
            $errors[] = 'Неверный ответ на проверочный пример. Попробуйте ещё раз.';
        }

        if (utf8Length($name) < 2 || utf8Length($name) > 100) {
            $errors[] = 'Имя должно содержать от 2 до 100 символов.';
        }

        if (strlen($email) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Введите корректный адрес электронной почты длиной не более 200 символов.';
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Пароль должен содержать от 8 до 72 байт.';
        }

        if ($password !== $confirmPassword) {
            $errors[] = 'Пароли не совпадают.';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        if ($this->userModel->getByEmail($email)) {
            return [
                'success' => false,
                'errors' => ['Пользователь с таким email уже существует.']
            ];
        }

        try {
            $this->userModel->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => 'user'
            ]);

            return [
                'success' => true,
                'message' => 'Регистрация успешно завершена.'
            ];

        } catch (PDOException $e) {
            error_log('Registration error: ' . $e->getMessage());

            return [
                'success' => false,
                'errors' => ['Не удалось выполнить регистрацию. Попробуйте позже.']
            ];
        }
    }

    /**
     * Выполняет вход пользователя в систему.
     *
     * @param array $data Данные формы входа.
     * @return array Результат авторизации.
     */
    public function login(array $data): array
    {
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $password === ''
        ) {
            return [
                'success' => false,
                'message' => 'Проверьте правильность введённых данных.'
            ];
        }

        $user = $this->userModel->authenticate($email, $password);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Неверный email или пароль.'
            ];
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        return [
            'success' => true,
            'message' => 'Вы успешно вошли в систему.',
            'role' => $user['role']
        ];
    }

    /**
     * Выполняет выход пользователя из системы.
     *
     * @return void
     */
    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Проверяет, авторизован ли пользователь.
     *
     * @return bool Результат проверки.
     */
    public function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Проверяет, является ли пользователь администратором.
     *
     * @return bool Результат проверки роли.
     */
    public function isAdmin(): bool
    {
        return $this->isAuthenticated()
            && ($_SESSION['user_role'] ?? '') === 'admin';
    }
}

