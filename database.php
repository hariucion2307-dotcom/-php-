<?php
declare(strict_types=1);
/**
 * Создаёт и повторно использует соединение с PostgreSQL в пределах запроса.
 *
 * @return PDO Соединение с исключениями при ошибках и ассоциативными строками результата.
 */
function database(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '5433';
    $name = getenv('DB_NAME') ?: 'eventora';
    $user = getenv('DB_USER') ?: 'eventora';
    $password = getenv('DB_PASSWORD') ?: 'eventora_dev_password';
    try {
        $pdo = new PDO(
            "pgsql:host={$host};port={$port};dbname={$name}",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        $pdo->exec("SET TIME ZONE 'Europe/Chisinau'");
    } catch (PDOException $exception) {
        error_log('Eventora database connection failed: ' . $exception->getMessage());
        http_response_code(503);
        exit('Сервис временно недоступен. Проверьте подключение к базе данных и повторите попытку.');
    }
    return $pdo;
}
