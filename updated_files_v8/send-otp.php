<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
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

$phone = trim((string)($_POST['phone'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$firstName = trim((string)($_POST['firstName'] ?? 'User'));

if ($phone === '' || $email === '') {
    echo json_encode(['success' => false, 'error' => 'Phone and Email are required to send OTP.']);
    exit;
}

// Generate a 6-digit OTP
$otpCode = (string)random_int(100000, 999999);
$expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

try {
    try {
        // Save to database
        $db = pdm_get_db();
        $stmt = $db->prepare('INSERT INTO phone_otps (phone, otp_code, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$phone, $otpCode, $expiresAt]);
    } catch (Exception $dbEx) {
        if (pdm_is_local()) {
            if (session_status() === PHP_SESSION_NONE) {
                @session_start();
            }
            $_SESSION['local_otp'] = [
                'phone' => $phone,
                'otp_code' => $otpCode,
                'expires_at' => $expiresAt,
                'verified' => 0
            ];
        } else {
            throw $dbEx;
        }
    }

    // Log OTP locally for offline debug / local testing
    $dataDir = __DIR__ . '/data';
    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0755, true);
    }
    $logFile = $dataDir . '/otp_log.txt';
    $logMessage = sprintf("[%s] Phone: %s | Email: %s | OTP: %s\n", date('Y-m-d H:i:s'), $phone, $email, $otpCode);
    file_put_contents($logFile, $logMessage, FILE_APPEND);

    // Send OTP to email via PHPMailer
    $debug = [];
    $mail = pdm_create_mailer($debug, false);
    $mail->isHTML(true);
    $mail->Subject = 'Verify Your Phone Number - OTP Code';
    $mail->addAddress($email, $firstName);

    $mail->Body = "
    <html>
    <head>
        <style>
            body {  line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
            .otp-box { display: inline-block; font-size: 24px; font-weight: bold; color: #ff8500; background: #fdfaf6; padding: 10px 20px; border-radius: 4px; border: 1px dashed #ff8500; margin: 15px 0; }
            .footer { font-size: 12px; color: #888; margin-top: 20px; border-top: 1px solid #eee; padding-top: 10px; }
        </style>
</head>
    <body>
        <div class='container'>
            <h2>Phone Verification OTP</h2>
            <p>Hi {$firstName},</p>
            <p>To verify your phone number and automatically create your account on PerformDigi Monetize, please use the following OTP verification code:</p>
            <div class='otp-box'>{$otpCode}</div>
            <p>This OTP is valid for 10 minutes. If you did not request this code, please ignore this email.</p>
            <div class='footer'>
                This is an automated message from PerformDigi Monetize.
            </div>
        </div>
    </body>
    </html>
    ";

    $mail->AltBody = "Hi {$firstName},\n\nTo verify your phone number, please use the following OTP verification code: {$otpCode}\n\nThis OTP is valid for 10 minutes.";
    $mail->send();

    echo json_encode(['success' => true, 'message' => 'OTP sent successfully to your email. Please check your inbox.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Failed to send OTP: ' . $e->getMessage()]);
}
