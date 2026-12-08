#!/bin/sh
set -eu
php -r '
$names = ["APP_BASE_URL", "MAIL_FROM", "SMTP_HOST", "SMTP_PORT", "SMTP_ENCRYPTION", "SMTP_USERNAME", "SMTP_PASSWORD"];
$settings = [];
foreach ($names as $name) {
    $value = getenv($name);
    if ($value !== false) {
        $settings[$name] = $value;
    }
}
file_put_contents("/run/eventora-settings.php", "<?php return " . var_export($settings, true) . ";\n", LOCK_EX);
'
chown www-data:www-data /run/eventora-settings.php
chmod 600 /run/eventora-settings.php
exec apache2-foreground
