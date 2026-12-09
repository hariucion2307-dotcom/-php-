<?php
declare(strict_types=1);
/**
 * Запускает сессию с безопасными параметрами cookie для серверного веб-приложения.
 *
 * @return void
 */
function start_app_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}
/**
 * Экранирует значение перед выводом в HTML.
 *
 * @param mixed $value Значение для экранирования.
 * @return string Безопасный HTML-текст.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
/**
 * Подсчитывает символы Unicode без необязательного расширения mbstring.
 *
 * @param string $value Текст для подсчёта.
 * @return int Количество символов или максимальное целое число при некорректном UTF-8.
 */
function text_length(string $value): int
{
    $count = preg_match_all('/./us', $value);

    return $count === false ? PHP_INT_MAX : $count;
}
/**
 * Создаёт фрагмент текста Unicode, не разрезая многобайтовый символ.
 *
 * @param string $value Исходный текст.
 * @param int $limit Максимальное количество символов.
 * @return string Текст, сокращённый до указанного количества символов.
 */
function text_excerpt(string $value, int $limit): string
{
    if (text_length($value) <= $limit) {
        return $value;
    }

    preg_match('/^.{0,' . max(0, $limit) . '}/us', $value, $matches);

    return ($matches[0] ?? '') . '…';
}
/**
 * Возвращает скалярное поле формы в виде строки без пробелов по краям.
 *
 * @param array<string,mixed> $input Отправленные данные формы.
 * @param string $key Имя поля.
 * @return string Значение поля без пробелов по краям или пустая строка при некорректном вводе.
 */
function form_string(array $input, string $key): string
{
    $value = $input[$key] ?? '';

    return is_string($value) || is_numeric($value) ? trim((string) $value) : '';
}

/**
 * Форматирует временную метку базы данных для часового пояса приложения.
 *
 * @param string $value Временная метка из PostgreSQL.
 * @return string Дата и время в числовом формате.
 */
function format_event_date(string $value): string
{
    return (new DateTimeImmutable($value))->setTimezone(new DateTimeZone('Europe/Chisinau'))->format('d.m.Y, H:i');
}
/**
 * Возвращает CSRF-токен для форм текущей сессии.
 *
 * @return string Случайный токен, связанный с сессией.
 */
function csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}
/**
 * Останавливает запрос, если отправленный CSRF-токен недействителен.
 *
 * @return void
 */
function verify_csrf_token(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';

    if (!is_string($submitted) || !is_string($expected) || $expected === '' || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        exit('Срок действия формы истёк. Вернитесь назад и отправьте её повторно.');
    }
}
/**
 * Возвращает арифметический вопрос CAPTCHA для текущей сессии.
 *
 * @return string Текст вопроса для формы.
 */
function captcha_question(): string
{
    if (!isset($_SESSION['captcha_answer'], $_SESSION['captcha_question'])) {
        $first = random_int(1, 9);
        $second = random_int(1, 9);
        $_SESSION['captcha_answer'] = (string) ($first + $second);
        $_SESSION['captcha_question'] = "Проверка: {$first} + {$second}";
    }

    return (string) $_SESSION['captcha_question'];
}
/**
 * Проверяет ответ CAPTCHA и делает задание одноразовым.
 *
 * @param array<string,mixed> $input Данные отправленной формы.
 * @return bool True при правильном ответе.
 */
function verify_captcha_answer(array $input): bool
{
    $expected = $_SESSION['captcha_answer'] ?? '';
    $submitted = form_string($input, 'captcha_answer');
    unset($_SESSION['captcha_answer'], $_SESSION['captcha_question']);

    return is_string($expected)
        && preg_match('/\A\d{1,2}\z/D', $submitted) === 1
        && hash_equals($expected, $submitted);
}
/**
 * Сохраняет одноразовое сообщение для следующего запроса страницы.
 *
 * @param string $message Сообщение для пользователя.
 * @param string $type Идентификатор оформления сообщения.
 * @return void
 */
function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
/**
 * Возвращает и удаляет текущее одноразовое сообщение.
 *
 * @return array{message:string,type:string}|null Данные сообщения или null, если сообщения нет.
 */
function take_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($message) ? $message : null;
}
/**
 * Перенаправляет текущий запрос и завершает выполнение.
 *
 * @param string $location Локальный URL приложения.
 * @return never
 */
function redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}
/**
 * Проверяет, что пользователь вошёл в систему.
 *
 * @return void
 */
function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        flash('Войдите в аккаунт, чтобы продолжить.', 'error');
        redirect('/login.php');
    }
}
/**
 * Проверяет, что текущий пользователь имеет роль администратора.
 *
 * @return void
 */
function require_admin(): void
{
    require_login();

    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Доступ разрешён только администратору.');
    }
}
/**
 * Проверяет и нормализует поля мероприятия, отправленные администратором.
 *
 * @param array<string,mixed> $input Отправленные значения формы.
 * @return array{data:array<string,mixed>,errors:list<string>} Нормализованные данные и сообщения об ошибках.
 */
function validate_event_input(array $input): array
{
    $title = form_string($input, 'title');
    $description = form_string($input, 'description');
    $location = form_string($input, 'location');
    $category = form_string($input, 'category');
    $dateInput = form_string($input, 'event_date');
    $priceInput = form_string($input, 'price');
    $capacityInput = form_string($input, 'capacity');
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $dateInput);
    $dateErrors = DateTimeImmutable::getLastErrors();
    $errors = [];
    if ($title === '' || text_length($title) > 140) {
        $errors[] = 'Название обязательно и должно быть не длиннее 140 символов.';
    }
    if ($description === '' || text_length($description) > 5000) {
        $errors[] = 'Описание обязательно и должно быть не длиннее 5000 символов.';
    }
    if ($location === '' || text_length($location) > 180) {
        $errors[] = 'Укажите место проведения (не более 180 символов).';
    }
    if (!in_array($category, ['Музыка', 'Образование', 'Искусство', 'Спорт', 'Технологии'], true)) {
        $errors[] = 'Выберите категорию из списка.';
    }
    if (
        $date === false
        || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
        || $date <= new DateTimeImmutable('now')
    ) {
        $errors[] = 'Укажите корректные дату и время в будущем.';
    }
    if (!is_numeric($priceInput) || (float) $priceInput < 0 || (float) $priceInput > 1000000) {
        $errors[] = 'Цена должна быть числом от 0 до 1 000 000 MDL.';
    }
    if (!ctype_digit($capacityInput) || (int) $capacityInput < 1 || (int) $capacityInput > 50000) {
        $errors[] = 'Количество билетов должно быть целым числом от 1 до 50 000.';
    }
    return [
        'data' => [
            'title' => $title,
            'description' => $description,
            'location' => $location,
            'category' => $category,
            'event_date' => $date instanceof DateTimeImmutable ? $date->format('Y-m-d H:i:sP') : '',
            'price' => is_numeric($priceInput) ? number_format((float) $priceInput, 2, '.', '') : '0.00',
            'capacity' => ctype_digit($capacityInput) ? (int) $capacityInput : 0,
            'accessible' => isset($input['accessible']),
        ],
        'errors' => $errors,
    ];
}
