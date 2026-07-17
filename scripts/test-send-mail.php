<?php
/**
 * Send a test enquiry email — run: php scripts/test-send-mail.php
 */
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/includes/mail.php';

$debug = [];

try {
    $mail = pdm_create_mailer($debug);
    $mail->isHTML(true);
    $mail->Subject = 'PDM local test — ' . date('Y-m-d H:i:s');
    $mail->Body = '<p>If you see this, SMTP is working from your local machine.</p>';
    $mail->send();
    echo "SUCCESS: Test email sent to " . (pdm_env('MAIL_TO') ?? '') . PHP_EOL;
} catch (Exception $e) {
    echo "FAILED: " . ($mail->ErrorInfo ?? $e->getMessage()) . PHP_EOL;
    if ($debug !== []) {
        echo implode(PHP_EOL, $debug) . PHP_EOL;
    }
    exit(1);
}
