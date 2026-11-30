<?php
/**
 * Подключение к базе данных PostgreSQL.
 *
 * Создаёт PDO-подключение для работы приложения Eventora.
 */
$host = getenv('EVENTORA_DB_HOST') ?: 'localhost';
$port = getenv('EVENTORA_DB_PORT') ?: '5432';
$dbname = getenv('EVENTORA_DB_NAME') ?: 'eventora';
$username = getenv('EVENTORA_DB_USER') ?: 'postgres';
$password = getenv('EVENTORA_DB_PASSWORD') ?: 'pass';

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname;connect_timeout=3",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

    $pdo->setAttribute(
        PDO::ATTR_EMULATE_PREPARES,
        false
    );

} catch (PDOException $e) {
    error_log('Database connection error: ' . $e->getMessage());

    die('Ошибка подключения к базе данных. Попробуйте позже.');
}
