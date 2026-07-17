<?php
/** @var list<int> $ports @var list<int> $ports */
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/includes/mail.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$ports = [
    ['465', PHPMailer::ENCRYPTION_SMTPS],
    ['587', PHPMailer::ENCRYPTION_STARTTLS],
];

$user = pdm_env('SMTP_USER', '') ?? '';
$pass = str_replace(' ', '', pdm_env('SMTP_PASS', '') ?? '');

foreach ($ports as [$port, $secure]) {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = (int) $port;
    $mail->SMTPSecure = $secure;
    $mail->SMTPAuth = true;
    $mail->Username = $user;
    $mail->Password = $pass;
    $mail->setFrom($user);
    $mail->addAddress(pdm_env('MAIL_TO', $user) ?? $user);
    $mail->Subject = 'test';
    $mail->Body = 'test';
    try {
        $mail->send();
        echo "OK Gmail port $port\n";
        exit(0);
    } catch (Exception $e) {
        echo "FAIL port $port: {$mail->ErrorInfo}\n";
    }
}
exit(1);
