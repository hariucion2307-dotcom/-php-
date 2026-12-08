<?php
declare(strict_types=1);
date_default_timezone_set('Europe/Chisinau');
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/helpers.php';
$composerAutoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
} else {
    require_once __DIR__ . '/models/User.php';
    require_once __DIR__ . '/models/Event.php';
    require_once __DIR__ . '/models/Booking.php';
    require_once __DIR__ . '/models/PasswordReset.php';
    require_once __DIR__ . '/services/PasswordResetMailer.php';
}
start_app_session();
$pdo = database();
$userModel = new User($pdo);
$eventModel = new Event($pdo);
$bookingModel = new Booking($pdo);
$passwordResetModel = new PasswordReset($pdo);
$runtimeSettingsPath = '/run/eventora-settings.php';
$runtimeSettings = is_file($runtimeSettingsPath) ? require $runtimeSettingsPath : [];
if (!is_array($runtimeSettings)) {
    throw new RuntimeException('Не удалось загрузить параметры приложения.');
}
$passwordResetMailer = new PasswordResetMailer($runtimeSettings);
