<?php
require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/includes/mail.php';

$debug = [];
$mail = pdm_create_mailer($debug);

echo "APP_ENV=" . (pdm_env('APP_ENV') ?? '') . PHP_EOL;
echo "SKIP_RECAPTCHA=" . (pdm_skip_recaptcha() ? 'yes' : 'no') . PHP_EOL;
echo "SMTP {$mail->Host}:{$mail->Port} auth=" . ($mail->SMTPAuth ? 'yes' : 'no') . PHP_EOL;
