
<?php

/**
 * Модель User.
 *
 * Отвечает за регистрацию, авторизацию,
 * получение и управление пользователями.
 */
class User
{
    /**
     * Подключение к базе данных.
     *
     * @var PDO
     */
    private PDO $pdo;

    /**
     * Конструктор модели User.
     *
     * @param PDO $pdo Подключение к базе данных.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Получает всех пользователей.
     *
     * @return array Список пользователей.
     */
    public function getAll(): array
    {
        $sql = "SELECT id, name, email, role, created_at
                FROM users
                ORDER BY id DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Получает пользователя по идентификатору.
     *
     * @param int $id Идентификатор пользователя.
     * @return array|false Данные пользователя или false.
     */
    public function getById(int $id): array|false
    {
        $sql = "SELECT id, name, email, role, created_at
                FROM users
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Находит пользователя по электронной почте.
     *
     * @param string $email Электронная почта.
     * @return array|false Данные пользователя или false.
     */
    public function getByEmail(string $email): array|false
    {
        $sql = "SELECT *
                FROM users
                WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Регистрирует нового пользователя.
     *
     * Пароль сохраняется в виде безопасного хеша.
     *
     * @param array $data Данные пользователя.
     * @return int Идентификатор созданного пользователя.
     */
    public function create(array $data): int
    {
        $role = $data['role'] ?? 'user';
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if (!in_array($role, ['user', 'organizer', 'admin'], true)) {
            throw new InvalidArgumentException('Недопустимая роль пользователя.');
        }

        if (utf8Length($name) < 2 || utf8Length($name) > 100) {
            throw new InvalidArgumentException('Имя должно содержать от 2 до 100 символов.');
        }

        if (strlen($email) > 200 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Укажите корректный email длиной не более 200 символов.');
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            throw new InvalidArgumentException('Пароль должен содержать от 8 до 72 байт.');
        }

        $sql = "INSERT INTO users
                (name, email, password, role)
                VALUES
                (:name, :email, :password, :role)
                RETURNING id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Проверяет правильность пароля пользователя.
     *
     * @param string $email Электронная почта.
     * @param string $password Введённый пароль.
     * @return array|false Данные пользователя или false.
     */
    public function authenticate(
        string $email,
        string $password
    ): array|false {
        $user = $this->getByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        return $user;
    }

    /**
     * Изменяет данные пользователя.
     *
     * @param int $id Идентификатор пользователя.
     * @param array $data Новые данные пользователя.
     * @return bool Результат изменения.
     */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE users
                SET name = :name,
                    email = :email,
                    role = :role
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'id' => $id
        ]);
    }

    /**
     * Обновляет имя и email профиля без изменения роли пользователя.
     *
     * @param int $id Идентификатор пользователя.
     * @param string $name Новое имя.
     * @param string $email Новый адрес электронной почты.
     * @return bool Результат обновления.
     */
    public function updateProfile(int $id, string $name, string $email): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE users SET name = :name, email = :email WHERE id = :id'
        );

        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'id' => $id
        ]);
    }

    /**
     * Удаляет пользователя.
     *
     * @param int $id Идентификатор пользователя.
     * @return bool Результат удаления.
     */
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    /**
     * Изменяет роль пользователя.
     *
     * @param int $id Идентификатор пользователя.
     * @param string $role Новая роль пользователя.
     * @return bool Результат изменения.
     */
    public function updateRole(int $id, string $role): bool
    {
        if (!in_array($role, ['user', 'organizer', 'admin'], true)) {
            return false;
        }

        $sql = "UPDATE users
                SET role = :role
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'role' => $role,
            'id' => $id
        ]);
    }
}

