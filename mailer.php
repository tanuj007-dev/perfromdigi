<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/includes/mail.php';

ini_set('display_errors', pdm_is_local() ? '1' : '0');
error_reporting(pdm_is_local() ? E_ALL : 0);

$wantsJson = pdm_wants_json();

if (!$wantsJson) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
} else {
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (!$wantsJson) {
        pdm_redirect('contact-us.php');
    }
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request method. Only POST is allowed.',
    ]);
    exit;
}

$verify = pdm_verify_captcha();
if (!$verify['ok']) {
    if (!$wantsJson) {
        pdm_redirect('contact-us.php?error=' . urlencode($verify['error'] ?? 'Captcha failed.'));
    }
    echo json_encode([
        'success' => false,
        'error' => $verify['error'] ?? 'Captcha failed.',
    ]);
    exit;
}

$firstName = trim((string) ($_POST['firstName'] ?? ''));
$lastName = trim((string) ($_POST['lastName'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$details = trim((string) ($_POST['details'] ?? ''));

$services = $_POST['services'] ?? $_POST['services[]'] ?? [];
if (!is_array($services)) {
    $services = $services !== '' ? [(string) $services] : [];
}
$servicesList = implode(', ', array_map('strval', $services));
$fullName = trim($firstName . ' ' . $lastName);

$debug = [];

try {
    $mail = pdm_create_mailer($debug);
    $mail->isHTML(true);
    $mail->Subject = 'New service request from ' . ($fullName !== '' ? $fullName : 'Website visitor');
    $mail->Body = '
        <h2>New inquiry received</h2>
        <p><strong>Name:</strong> ' . htmlspecialchars($fullName) . '</p>
        <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
        <p><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>
        <p><strong>Services:</strong> ' . htmlspecialchars($servicesList) . '</p>
        <p><strong>Details:</strong></p>
        <p>' . nl2br(htmlspecialchars($details)) . '</p>
    ';

    if ($email !== '') {
        $mail->addReplyTo($email, $fullName !== '' ? $fullName : $email);
    }

    $mail->send();

    if (!$wantsJson) {
        pdm_redirect('thank_you.php');
    }

    echo json_encode([
        'success' => true,
        'message' => 'Email sent successfully',
    ]);
} catch (Exception $e) {
    $errorMsg = $mail->ErrorInfo ?: $e->getMessage();

    if (!$wantsJson) {
        pdm_redirect('contact-us.php?error=' . urlencode('Could not send your message. Please try again or call us.'));
    }

    $payload = [
        'success' => false,
        'error' => $errorMsg,
    ];
    if (pdm_is_local() && $debug !== []) {
        $payload['debug'] = $debug;
    }
    echo json_encode($payload);
}
