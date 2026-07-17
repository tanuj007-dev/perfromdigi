<?php
/**
 * Shared PHPMailer setup from .env
 */
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

require_once dirname(__DIR__) . '/config.php';
require_once __DIR__ . '/captcha.php';

if (!function_exists('pdm_create_mailer')) {
    /**
     * @param list<string> $debugLog
     */
    function pdm_create_mailer(array &$debugLog = [], bool $includeAdmin = true): PHPMailer
    {
        $mail = new PHPMailer(true);

        $debugLevel = (int) (pdm_env('SMTP_DEBUG', pdm_is_local() ? '2' : '0') ?? '0');
        $mail->SMTPDebug = $debugLevel;
        $mail->Debugoutput = static function (string $str, int $level) use (&$debugLog): void {
            $debugLog[] = $str;
        };

        $mail->isSMTP();
        $mail->Host = pdm_env('SMTP_HOST', '127.0.0.1') ?? '127.0.0.1';
        $mail->Port = (int) (pdm_env('SMTP_PORT', '1025') ?? '1025');

        $secure = strtolower(pdm_env('SMTP_SECURE', '') ?? '');
        if ($secure === 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($secure === 'ssl' || $secure === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            $mail->SMTPAutoTLS = false;
            $mail->SMTPSecure = false;
        }

        $useAuth = pdm_env_bool('SMTP_AUTH', false);
        $mail->SMTPAuth = $useAuth;
        if ($useAuth) {
            $mail->Username = pdm_env('SMTP_USER', '') ?? '';
            $mail->Password = str_replace(' ', '', pdm_env('SMTP_PASS', '') ?? '');
        }

        $mail->Timeout = 20;
        $mail->SMTPKeepAlive = false;

        $from = pdm_env('MAIL_FROM', 'noreply@localhost.test') ?? 'noreply@localhost.test';
        $fromName = pdm_env('MAIL_FROM_NAME', 'PerformDigi Website') ?? 'PerformDigi Website';
        $mail->setFrom($from, $fromName);

        if ($includeAdmin) {
            $to = pdm_env('MAIL_TO', $from) ?? $from;
            $toName = pdm_env('MAIL_TO_NAME', 'Inbox') ?? 'Inbox';
            $mail->addAddress($to, $toName);
        }

        return $mail;
    }
}

if (!function_exists('pdm_wants_json')) {
    function pdm_wants_json(): bool
    {
        if (!empty($_POST['ajax']) || !empty($_GET['ajax'])) {
            return true;
        }
        $xhr = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
        if ($xhr === 'xmlhttprequest') {
            return true;
        }
        $accept = (string) ($_SERVER['HTTP_ACCEPT'] ?? '');
        return str_contains($accept, 'application/json');
    }
}

if (!function_exists('pdm_redirect')) {
    function pdm_redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }
}

if (!function_exists('pdm_verify_recaptcha')) {
    function pdm_verify_recaptcha(string $token): array
    {
        if (pdm_skip_recaptcha()) {
            return ['ok' => true];
        }

        if ($token === '') {
            return ['ok' => false, 'error' => 'Please verify you are not a robot.'];
        }

        $secret = pdm_env('RECAPTCHA_SECRET', '') ?? '';
        if ($secret === '') {
            return ['ok' => false, 'error' => 'reCAPTCHA is not configured (set RECAPTCHA_SECRET or SKIP_RECAPTCHA=true).'];
        }

        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query([
                    'secret' => $secret,
                    'response' => $token,
                ]),
                'timeout' => 10,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        $data = $response ? json_decode($response, true) : null;

        if (!is_array($data) || empty($data['success'])) {
            return ['ok' => false, 'error' => 'Human verification failed.'];
        }

        return ['ok' => true];
    }
}
