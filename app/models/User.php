<?php
declare(strict_types=1);
/**
 * Управляет учётными записями приложения и их ролями.
 */
final class User
{
    /**
     * Создаёт модель пользователей для работы с PostgreSQL.
     *
     * @param PDO $pdo Активное соединение с базой данных.
     */
    public function __construct(private PDO $pdo)
    {
    }
    /**
     * Находит учётную запись по уникальному адресу электронной почты.
     *
     * @param string $email Нормализованный адрес электронной почты.
     * @return array<string,mixed>|null Запись пользователя или null, если она отсутствует.
     */
    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    /**
     * Находит учётную запись по идентификатору.
     *
     * @param int $id Идентификатор пользователя.
     * @return array<string,mixed>|null Запись пользователя или null, если она отсутствует.
     */
    public function find(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT id, name, email, role, created_at FROM users WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }

    /**
     * Создаёт учётную запись пользователя или администратора.
     *
     * @param string $name Отображаемое имя.
     * @param string $email Уникальный адрес электронной почты.
     * @param string $passwordHash Хеш пароля, созданный функцией password_hash().
     * @param string $role Роль учётной записи.
     * @return int Идентификатор новой учётной записи.
     */
    public function create(string $name, string $email, string $passwordHash, string $role = 'user'): int
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role)
             VALUES (:name, :email, :password_hash, :role)
             RETURNING id'
        );
        $statement->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => $role,
        ]);
        return (int) $statement->fetchColumn();
    }
}
