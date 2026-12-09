<?php
declare(strict_types=1);
/**
 * Управляет одноразовыми ссылками для восстановления пароля.
 */
final class PasswordReset
{
    /**
     * Создаёт модель восстановления пароля.
     *
     * @param PDO $pdo Активное соединение с базой данных.
     */
    public function __construct(private PDO $pdo)
    {
    }
    /**
     * Создаёт токен для существующего адреса электронной почты.
     *
     * @param string $email Адрес пользователя.
     * @return string|null Открытый токен для письма или null при неизвестном адресе/ограничении частоты.
     */
    public function issueForEmail(string $email): ?string
    {
        $userStatement = $this->pdo->prepare('SELECT id FROM users WHERE email = :email');
        $userStatement->execute(['email' => $email]);
        $userId = $userStatement->fetchColumn();

        if ($userId === false) {
            return null;
        }
        $token = bin2hex(random_bytes(32));
        $statement = $this->pdo->prepare(
            'INSERT INTO password_reset_tokens (user_id, token_hash, expires_at, created_at)
             VALUES (:user_id, :token_hash, CURRENT_TIMESTAMP + INTERVAL \'1 hour\', CURRENT_TIMESTAMP)
             ON CONFLICT (user_id) DO UPDATE
             SET token_hash = EXCLUDED.token_hash,
                 expires_at = EXCLUDED.expires_at,
                 created_at = EXCLUDED.created_at
             WHERE password_reset_tokens.created_at <= CURRENT_TIMESTAMP - INTERVAL \'1 minute\'
             RETURNING user_id'
        );
        $statement->execute([ 'user_id' => (int) $userId, 'token_hash' => hash('sha256', $token), ]);
        return $statement->fetchColumn() === false ? null : $token;
    }
    /**
     * Проверяет, что ссылка существует и ещё не истекла.
     *
     * @param string $token Открытый токен из ссылки восстановления.
     * @return bool True, если токен можно использовать.
     */
    public function isValid(string $token): bool
    {
        if (!$this->hasValidFormat($token)) {
            return false;
        }
        $statement = $this->pdo->prepare( 'SELECT 1 FROM password_reset_tokens WHERE token_hash = :token_hash AND expires_at > CURRENT_TIMESTAMP');
        $statement->execute(['token_hash' => hash('sha256', $token)]);
        return $statement->fetchColumn() !== false;
    }
    /**
     * Меняет пароль и удаляет использованный токен в одной транзакции.
     *
     * @param string $token Открытый токен из ссылки восстановления.
     * @param string $passwordHash Новый хеш пароля.
     * @return bool True при успешном сбросе, иначе false.
     */
    public function resetPassword(string $token, string $passwordHash): bool
    {
        if (!$this->hasValidFormat($token)) {
            return false;
        }
        $this->pdo->beginTransaction();
        try {
            $tokenStatement = $this->pdo->prepare(
                'SELECT user_id
                 FROM password_reset_tokens
                 WHERE token_hash = :token_hash AND expires_at > CURRENT_TIMESTAMP
                 FOR UPDATE'
            );
            $tokenStatement->execute(['token_hash' => hash('sha256', $token)]);
            $userId = $tokenStatement->fetchColumn();
            if ($userId === false) {
                $this->pdo->rollBack();

                return false;
            }
            $userStatement = $this->pdo->prepare(
                'UPDATE users SET password_hash = :password_hash WHERE id = :user_id'
            );
            $userStatement->execute([
                'password_hash' => $passwordHash,
                'user_id' => (int) $userId,
            ]);
            $deleteStatement = $this->pdo->prepare(
                'DELETE FROM password_reset_tokens WHERE user_id = :user_id'
            );
            $deleteStatement->execute(['user_id' => (int) $userId]);
            $this->pdo->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
    /**
     * Удаляет токен, если письмо не удалось отправить.
     *
     * @param string $token Открытый токен, выданный для отправки.
     * @return void
     */
    public function revoke(string $token): void
    {
        if (!$this->hasValidFormat($token)) {
            return;
        }
        $statement = $this->pdo->prepare(
            'DELETE FROM password_reset_tokens WHERE token_hash = :token_hash'
        );
        $statement->execute(['token_hash' => hash('sha256', $token)]);
    }
    /**
     * Проверяет формат случайного токена.
     *
     * @param string $token Значение токена.
     * @return bool True, если токен состоит из 64 шестнадцатеричных символов.
     */
    private function hasValidFormat(string $token): bool
    {
        return preg_match('/\A[a-f0-9]{64}\z/D', $token) === 1;
    }
}
