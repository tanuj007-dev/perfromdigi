<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/includes/mail.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
    exit;
}

// Captcha verification
$verify = pdm_verify_captcha();
if (!$verify['ok']) {
    echo json_encode(['success' => false, 'error' => $verify['error'] ?? 'Captcha verification failed.']);
    exit;
}

// Collect data
$firstName  = trim((string)($_POST['firstName'] ?? ''));
$lastName   = trim((string)($_POST['lastName'] ?? ''));
$email      = trim((string)($_POST['email'] ?? ''));
$phone      = trim((string)($_POST['phone'] ?? ''));
$formType   = trim((string)($_POST['form_type'] ?? 'Website Requirement'));
$details    = trim((string)($_POST['details'] ?? ''));
$company    = trim((string)($_POST['company'] ?? ''));
$fullName   = trim($firstName . ' ' . $lastName);

// Handle logo file upload if present
if (isset($_FILES['web_logo_file']) && $_FILES['web_logo_file']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['web_logo_file']['tmp_name'];
    $fileName = $_FILES['web_logo_file']['name'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));
    
    // Sanitize file name
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    
    $uploadFileDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0755, true);
    }
    $dest_path = $uploadFileDir . $newFileName;
    
    if (move_uploaded_file($fileTmpPath, $dest_path)) {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $uploadedFileUrl = $protocol . '://' . $host . '/uploads/' . $newFileName;
        
        $details .= "\n=== UPLOADED LOGO FILE ===\n" . $uploadedFileUrl . "\n";
    }
}

// Handle legal/content file upload if present
if (isset($_FILES['web_legal_file']) && $_FILES['web_legal_file']['error'] === UPLOAD_ERR_OK) {
    $fileTmpPath = $_FILES['web_legal_file']['tmp_name'];
    $fileName = $_FILES['web_legal_file']['name'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));
    
    // Sanitize file name
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    
    $uploadFileDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0755, true);
    }
    $dest_path = $uploadFileDir . $newFileName;
    
    if (move_uploaded_file($fileTmpPath, $dest_path)) {
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $uploadedFileUrl = $protocol . '://' . $host . '/uploads/' . $newFileName;
        
        $details .= "\n=== UPLOADED CONTENT FILE ===\n" . $uploadedFileUrl . "\n";
    }
}

// Handle multiple product images upload if present
if (isset($_FILES['eco_prod_images']) && is_array($_FILES['eco_prod_images']['name'])) {
    $uploadedUrls = [];
    $uploadFileDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadFileDir)) {
        mkdir($uploadFileDir, 0755, true);
    }
    
    foreach ($_FILES['eco_prod_images']['name'] as $key => $name) {
        if ($_FILES['eco_prod_images']['error'][$key] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['eco_prod_images']['tmp_name'][$key];
            $fileNameCmps = explode(".", $name);
            $fileExtension = strtolower(end($fileNameCmps));
            
            // Sanitize file name
            $newFileName = md5(time() . $name . $key) . '.' . $fileExtension;
            $dest_path = $uploadFileDir . $newFileName;
            
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $uploadedUrls[] = $protocol . '://' . $host . '/uploads/' . $newFileName;
            }
        }
    }
    if (!empty($uploadedUrls)) {
        $details .= "\n=== UPLOADED PRODUCT IMAGES ===\n" . implode("\n", $uploadedUrls) . "\n";
    }
}

if ($firstName === '' || $email === '' || $phone === '') {
    echo json_encode(['success' => false, 'error' => 'Name, email, and phone are required.']);
    exit;
}

// ─── Save submission to JSON storage ────────────────────────────────────────
$dataDir  = __DIR__ . '/data';
$dataFile = $dataDir . '/requirements.json';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0755, true);
}

$submissions = [];
if (file_exists($dataFile)) {
    $raw = file_get_contents($dataFile);
    if ($raw !== false) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $submissions = $decoded;
        }
    }
}

$newEntry = [
    'id'         => uniqid('req_', true),
    'created_at' => date('Y-m-d H:i:s'),
    'firstName'  => $firstName,
    'lastName'   => $lastName,
    'fullName'   => $fullName,
    'email'      => $email,
    'phone'      => $phone,
    'company'    => $company,
    'form_type'  => $formType,
    'details'    => $details,
    'status'     => 'New',
];

array_unshift($submissions, $newEntry); // newest first

file_put_contents($dataFile, json_encode($submissions, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// ─── Send email notification ─────────────────────────────────────────────────
$debug = [];

try {
    $mail = pdm_create_mailer($debug);
    $mail->isHTML(true);
    $mail->Subject = '[Requirements Inquiry] ' . $formType . ' from ' . ($fullName !== '' ? $fullName : 'Website visitor');

    $detailsHtml = nl2br(htmlspecialchars($details));

    $mail->Body = '
    <!DOCTYPE html>
    <html>
    <head>
      <meta charset="utf-8">
      <style>
        body {  background: #f4f4f4; margin: 0; padding: 0; }
        .wrapper { max-width: 620px; margin: 30px auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #053c7d, #ff8500); padding: 30px 40px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 22px; }
        .header p { color: rgba(255,255,255,0.85); margin: 6px 0 0; font-size: 14px; }
        .badge { display: inline-block; background: rgba(255,255,255,0.2); color: #fff; padding: 4px 16px; border-radius: 20px; font-size: 13px; margin-top: 10px; }
        .body { padding: 35px 40px; }
        .info-row { display: flex; border-bottom: 1px solid #f0f0f0; padding: 12px 0; }
        .info-label { width: 140px; font-weight: 700; color: #053c7d; font-size: 14px; flex-shrink: 0; }
        .info-value { color: #333; font-size: 14px; flex: 1; }
        .details-box { background: #f8f9fa; border-left: 4px solid #ff8500; border-radius: 6px; padding: 20px; margin-top: 25px; }
        .details-box h3 { color: #053c7d; margin: 0 0 12px; font-size: 15px; }
        .details-box pre {  font-size: 13px; color: #444; white-space: pre-wrap; margin: 0; line-height: 1.7; }
        .footer { background: #f8f9fa; padding: 20px 40px; text-align: center; }
        .footer p { color: #888; font-size: 12px; margin: 0; }
        .footer a { color: #ff8500; text-decoration: none; }
      </style>
</head>
    <body>
      <div class="wrapper">
        <div class="header">
          <h1>📋 New Requirements Inquiry</h1>
          <p>A client has submitted a requirement form on your website</p>
          <span class="badge">' . htmlspecialchars($formType) . '</span>
        </div>
        <div class="body">
          <div class="info-row">
            <span class="info-label">Client Name</span>
            <span class="info-value"><strong>' . htmlspecialchars($fullName) . '</strong></span>
          </div>
          <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value"><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></span>
          </div>
          <div class="info-row">
            <span class="info-label">Phone</span>
            <span class="info-value"><a href="tel:' . htmlspecialchars($phone) . '">' . htmlspecialchars($phone) . '</a></span>
          </div>
          ' . ($company !== '' ? '<div class="info-row"><span class="info-label">Company</span><span class="info-value">' . htmlspecialchars($company) . '</span></div>' : '') . '
          <div class="info-row">
            <span class="info-label">Submitted At</span>
            <span class="info-value">' . date('d M Y, h:i A') . '</span>
          </div>

          <div class="details-box">
            <h3>📝 Requirement Details</h3>
            <pre>' . htmlspecialchars($details) . '</pre>
          </div>
        </div>
        <div class="footer">
          <p>This inquiry was submitted via <a href="https://performdigimonetize.com">PerformDigi Monetize</a> requirements form.</p>
          <p style="margin-top:6px;">View all submissions in the <a href="' . (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] . '/admin.php' : '#') . '">Admin Panel</a></p>
        </div>
      </div>
    </body>
    </html>';

    $mail->AltBody = "New Requirements Inquiry\n\n"
        . "Form Type: {$formType}\n"
        . "Name: {$fullName}\n"
        . "Email: {$email}\n"
        . "Phone: {$phone}\n"
        . ($company !== '' ? "Company: {$company}\n" : '')
        . "\n--- Requirement Details ---\n"
        . $details;

    if ($email !== '') {
        $mail->addReplyTo($email, $fullName !== '' ? $fullName : $email);
    }

    $mail->send();

    echo json_encode(['success' => true, 'message' => 'Requirement submitted successfully.']);

} catch (Exception $e) {
    $errorMsg = isset($mail) ? $mail->ErrorInfo : $e->getMessage();

    // Even if mail fails, we already saved the data — so partial success
    $payload = ['success' => true, 'message' => 'Requirement saved. Email notification failed: ' . $errorMsg];
    if (pdm_is_local() && $debug !== []) {
        $payload['debug'] = $debug;
    }
    echo json_encode($payload);
}
