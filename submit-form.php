<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/includes/mail.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$verify = pdm_verify_captcha();
if (!$verify['ok']) {
    http_response_code(400);
    echo htmlspecialchars($verify['error'] ?? 'Human verification failed.');
    exit;
}

$position = trim((string) ($_POST['position'] ?? ''));
$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $email === '' || !isset($_FILES['resume'])) {
    http_response_code(400);
    echo 'Name, email, and resume are required.';
    exit;
}

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$originalName = basename((string) $_FILES['resume']['name']);
$safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName) ?: 'resume';
$targetFile = $uploadDir . uniqid('resume_', true) . '_' . $safeName;

if (!move_uploaded_file($_FILES['resume']['tmp_name'], $targetFile)) {
    http_response_code(500);
    echo 'Could not upload resume.';
    exit;
}

$debug = [];

try {
    $mail = pdm_create_mailer($debug);

    $hrTo = pdm_env('MAIL_HR_TO', pdm_env('MAIL_TO', '') ?? '');
    if ($hrTo !== '') {
        $mail->clearAddresses();
        $mail->addAddress($hrTo, pdm_env('MAIL_HR_TO_NAME', 'HR') ?? 'HR');
    }

    if ($email !== '') {
        $mail->addReplyTo($email, $name);
    }

    $mail->addAttachment($targetFile, $originalName);
    $mail->isHTML(false);
    $mail->Subject = 'New application: ' . ($position !== '' ? $position : 'General');
    $mail->Body = "Position: {$position}\nName: {$name}\nEmail: {$email}\nPhone: {$phone}\n\nMessage:\n{$message}";

    $mail->send();

    header('Location: thank_you.php');
    exit;
} catch (Exception $e) {
    http_response_code(500);
    if (pdm_is_local()) {
        header('Content-Type: text/plain; charset=UTF-8');
        $err = isset($mail) ? $mail->ErrorInfo : $e->getMessage();
        echo "Mail failed: {$err}\n\n";
        if ($debug !== []) {
            echo "SMTP debug:\n" . implode("\n", $debug);
        }
        exit;
    }
    echo 'Message could not be sent. Please try again later.';
}
