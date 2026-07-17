<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/sms.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/includes/mail.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$phoneRaw = trim((string)($_POST['phone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$firstName = trim((string)($_POST['firstName'] ?? 'User'));

if ($phoneRaw === '') {
    echo json_encode(['success' => false, 'error' => 'Mobile number is required to send OTP.']);
    exit;
}

$phone = pdm_normalize_phone($phoneRaw);
if (strlen($phone) < 10) {
    echo json_encode(['success' => false, 'error' => 'Please enter a valid 10-digit mobile number.']);
    exit;
}

// Keep last 10 digits for Indian mobiles
if (strlen($phone) > 10) {
    $phone = substr($phone, -10);
}

$otpCode = (string) random_int(100000, 999999);
$expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

try {
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }

    try {
        $db = pdm_get_db();
        $stmt = $db->prepare('INSERT INTO phone_otps (phone, otp_code, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$phone, $otpCode, $expiresAt]);
    } catch (Exception $dbEx) {
        if (pdm_is_local()) {
            $_SESSION['local_otp'] = [
                'phone' => $phone,
                'otp_code' => $otpCode,
                'expires_at' => $expiresAt,
                'verified' => 0,
            ];
        } else {
            // Still allow session OTP if DB insert fails (e.g. table missing)
            $_SESSION['local_otp'] = [
                'phone' => $phone,
                'otp_code' => $otpCode,
                'expires_at' => $expiresAt,
                'verified' => 0,
            ];
        }
    }

    // Always keep a session copy so verify works even if DB phone format differs
    $_SESSION['local_otp'] = [
        'phone' => $phone,
        'otp_code' => $otpCode,
        'expires_at' => $expiresAt,
        'verified' => 0,
    ];

    $dataDir = __DIR__ . '/data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0755, true);
    }
    file_put_contents(
        $dataDir . '/otp_log.txt',
        sprintf("[%s] Phone: %s | Email: %s | OTP: %s | Provider: %s\n", date('Y-m-d H:i:s'), $phone, $email, $otpCode, pdm_sms_provider()),
        FILE_APPEND
    );

    $smsMessage = "Your PerformDigi Monetize OTP is {$otpCode}. Valid for 10 minutes. Do not share this code.";
    $channels = [];
    $errors = [];

    // 1) Real SMS when a provider API key is configured
    $provider = pdm_sms_provider();
    $smsSent = false;
    if ($provider !== 'log' && $provider !== 'none') {
        $smsResult = pdm_send_sms($phone, $smsMessage);
        if (!empty($smsResult['success'])) {
            $smsSent = true;
            $channels[] = 'sms';
        } else {
            $errors[] = 'SMS: ' . ($smsResult['error'] ?? 'failed');
        }
    }

    // 2) Email backup (always attempt when email is present) so OTP is never lost
    $emailSent = false;
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $debug = [];
            $mail = pdm_create_mailer($debug, false);
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP Code - PerformDigi Monetize';
            $mail->addAddress($email, $firstName);
            $mail->Body = '<div style="font-family:Arial,sans-serif;max-width:520px;margin:0 auto;padding:20px;border:1px solid #eee;border-radius:12px;">'
                . '<h2 style="color:#053c7d;margin:0 0 10px;">Phone Verification OTP</h2>'
                . '<p>Hi ' . htmlspecialchars($firstName) . ',</p>'
                . '<p>Use this OTP to verify your mobile number <strong>' . htmlspecialchars($phone) . '</strong>:</p>'
                . '<div style="font-size:28px;font-weight:800;letter-spacing:6px;color:#ff8500;background:#fff7ed;border:1px dashed #ff8500;display:inline-block;padding:10px 18px;border-radius:8px;margin:12px 0;">'
                . htmlspecialchars($otpCode) . '</div>'
                . '<p style="color:#666;font-size:13px;">Valid for 10 minutes. Do not share this code.</p>'
                . '</div>';
            $mail->AltBody = "Your OTP is {$otpCode}. Valid for 10 minutes.";
            $mail->send();
            $emailSent = true;
            $channels[] = 'email';
        } catch (Throwable $mailEx) {
            $errors[] = 'Email: ' . $mailEx->getMessage();
        }
    }

    // If no real SMS provider is configured, do not pretend SMS was delivered
    if (!$smsSent && ($provider === 'log' || $provider === 'none')) {
        $errors[] = 'SMS gateway not configured (SMS_PROVIDER=log). Add FAST2SMS_API_KEY / MSG91 / Twilio in .env to deliver OTP to mobile.';
    }

    if (!$smsSent && !$emailSent) {
        echo json_encode([
            'success' => false,
            'error' => 'Could not deliver OTP. ' . implode(' | ', $errors),
            'channels' => [],
        ]);
        exit;
    }

    $messageParts = [];
    if ($smsSent) {
        $messageParts[] = 'OTP sent via SMS to mobile ending with ' . substr($phone, -4);
    }
    if ($emailSent) {
        $messageParts[] = 'OTP also sent to your email';
    }
    if (!$smsSent && $emailSent) {
        $messageParts = ['SMS gateway is not configured yet, so OTP was sent to your email (' . $email . '). Check inbox/spam'];
    }

    $response = [
        'success' => true,
        'message' => implode('. ', $messageParts) . '.',
        'channels' => $channels,
        'sms_sent' => $smsSent,
        'email_sent' => $emailSent,
        'provider' => $smsSent ? $provider : ($emailSent ? 'email' : 'none'),
    ];

    // Local / log mode: expose OTP in UI for testing
    if (pdm_is_local() || $provider === 'log' || !$smsSent) {
        $response['otp_debug'] = $otpCode;
    }

    if (!empty($errors) && pdm_is_local()) {
        $response['debug_errors'] = $errors;
    }

    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Failed to send OTP: ' . $e->getMessage()]);
}
