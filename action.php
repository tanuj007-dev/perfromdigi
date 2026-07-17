<?php
/**
 * Handler for modal forms (class="bform") — name, email, phone, web, comp
 */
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
    echo $verify['error'] ?? 'Human verification failed.';
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$web = trim((string) ($_POST['web'] ?? ''));
$comp = trim((string) ($_POST['comp'] ?? ''));

if ($name === '' || $email === '' || $phone === '') {
    http_response_code(400);
    echo 'Name, email, and phone are required.';
    exit;
}

$debug = [];

try {
    $mail = pdm_create_mailer($debug);
    $mail->isHTML(true);
    $mail->Subject = 'Sales inquiry from ' . $name;
    $mail->Body = '
        <h2>New sales / modal form submission</h2>
        <p><strong>Name:</strong> ' . htmlspecialchars($name) . '</p>
        <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
        <p><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>
        <p><strong>Website:</strong> ' . htmlspecialchars($web) . '</p>
        <p><strong>Company:</strong> ' . htmlspecialchars($comp) . '</p>
        <p><strong>Page:</strong> ' . htmlspecialchars((string) ($_SERVER['HTTP_REFERER'] ?? '')) . '</p>
    ';

    if ($email !== '') {
        $mail->addReplyTo($email, $name);
    }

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
    echo 'Could not send your message. Please try again or call us directly.';
    exit;
}
