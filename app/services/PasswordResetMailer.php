<?php
declare(strict_types=1);
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;
/**
 * Проверяет настройки почты и отправляет письма для восстановления доступа.
 */
final class PasswordResetMailer
{
    /**
     * Создаёт сервис отправки писем с параметрами окружения приложения.
     *
     * @param array<string,string> $settings Настройки, переданные контейнером.
     */
    public function __construct(private array $settings = [])
    {
    }
    /**
     * Возвращает причину, по которой отправка писем пока недоступна.
     *
     * @return string|null Сообщение об ошибке конфигурации или null при готовой почте.
     */
    public function configurationError(): ?string
    {
        if (!class_exists(Transport::class)) {
            return 'Для отправки писем установите зависимости Composer командой composer install.';
        }
        if (trim($this->environmentValue('SMTP_HOST', '127.0.0.1')) === '') {
            return 'Восстановление пароля временно недоступно: укажите SMTP_HOST в настройках приложения.';
        }
        if (!filter_var($this->environmentValue('MAIL_FROM', 'no-reply@example.com'), FILTER_VALIDATE_EMAIL)) {
            return 'Восстановление пароля временно недоступно: укажите корректный MAIL_FROM.';
        }
        $baseUrl = $this->environmentValue('APP_BASE_URL', 'http://localhost:8000');
        $scheme = parse_url($baseUrl, PHP_URL_SCHEME);
        if (filter_var($baseUrl, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
            return 'Восстановление пароля временно недоступно: проверьте APP_BASE_URL.';
        }
        $port = filter_var($this->environmentValue('SMTP_PORT', '1025'), FILTER_VALIDATE_INT);
        if ($port === false || $port < 1 || $port > 65535) {
            return 'Восстановление пароля временно недоступно: проверьте SMTP_PORT.';
        }
        $encryption = $this->environmentValue('SMTP_ENCRYPTION', 'none');
        if (!in_array($encryption, ['tls', 'ssl', 'none'], true)) {
            return 'Восстановление пароля временно недоступно: SMTP_ENCRYPTION должен быть tls, ssl или none.';
        }
        $username = $this->environmentValue('SMTP_USERNAME');
        $password = $this->environmentValue('SMTP_PASSWORD');
        if (($username === '') !== ($password === '')) {
            return 'Восстановление пароля временно недоступно: заполните оба поля SMTP_USERNAME и SMTP_PASSWORD.';
        }
        return null;
    }
    /**
     * Отправляет ссылку с одноразовым токеном на указанный адрес.
     *
     * @param string $email Адрес получателя.
     * @param string $token Случайный токен для сброса пароля.
     * @return void
     */
    public function sendResetLink(string $email, string $token): void
    {
        $configurationError = $this->configurationError();
        if ($configurationError !== null) {
            throw new RuntimeException($configurationError);
        }
        $host = trim($this->environmentValue('SMTP_HOST', '127.0.0.1'));
        $port = (int) $this->environmentValue('SMTP_PORT', '1025');
        $encryption = $this->environmentValue('SMTP_ENCRYPTION', 'none');
        $username = $this->environmentValue('SMTP_USERNAME');
        $password = $this->environmentValue('SMTP_PASSWORD');
        $credentials = $username === ''
            ? ''
            : rawurlencode($username) . ':' . rawurlencode($password) . '@';
        $scheme = $encryption === 'ssl' ? 'smtps' : 'smtp';
        $query = match ($encryption) {
            'tls' => '?encryption=tls',
            'none' => '?encryption=null',
            default => '',
        };
        $dsn = $scheme . '://' . $credentials . $host . ':' . $port . $query;
        $baseUrl = rtrim($this->environmentValue('APP_BASE_URL', 'http://localhost:8000'), '/');
        $resetUrl = $baseUrl . '/reset_password.php?token=' . rawurlencode($token);
        $message = (new Email())
            ->from($this->environmentValue('MAIL_FROM', 'no-reply@example.com'))
            ->to($email)
            ->subject('Восстановление пароля Eventora')
            ->text(
                "Мы получили запрос на смену пароля Eventora.\n\n"
                . "Чтобы установить новый пароль, откройте ссылку: {$resetUrl}\n"
                . "Ссылка действует один час и может быть использована только один раз. "
                . "Если запрос отправили не вы, просто проигнорируйте это письмо."
            )
            ->html(
                '<p>Мы получили запрос на смену пароля Eventora.</p>'
                . '<p><a href="' . htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">'
                . 'Создать новый пароль</a></p>'
                . '<p>Ссылка действует один час и может быть использована только один раз. '
                . 'Если запрос отправили не вы, просто проигнорируйте это письмо.</p>'
            );
        (new Mailer(Transport::fromDsn($dsn)))->send($message);
    }
    /**
     * Читает настройку из окружения CLI или веб-сервера.
     *
     * @param string $name Имя переменной окружения.
     * @param string $default Значение по умолчанию.
     * @return string Значение настройки.
     */
    private function environmentValue(string $name, string $default = ''): string
    {
        if (array_key_exists($name, $this->settings)) {
            return $this->settings[$name];
        }
        $value = getenv($name);
        if (is_string($value) && $value !== '') {
            return $value;
        }
        foreach ([$_SERVER, $_ENV] as $source) {
            if (isset($source[$name]) && is_string($source[$name]) && $source[$name] !== '') {
                return $source[$name];
            }
        }
        return $default;
    }
}
