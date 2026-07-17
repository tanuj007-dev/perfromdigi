<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/sms.php';

if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$phoneRaw = trim((string)($_POST['phone'] ?? ''));
$otp = trim((string)($_POST['otp'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$firstName = trim((string)($_POST['firstName'] ?? ''));
$lastName = trim((string)($_POST['lastName'] ?? ''));

$phone = pdm_normalize_phone($phoneRaw);
if (strlen($phone) > 10) {
    $phone = substr($phone, -10);
}

if ($phone === '' || $otp === '') {
    echo json_encode(['success' => false, 'error' => 'Phone number and OTP are required.']);
    exit;
}

try {
    $user = null;
    $verified = false;
    $db = null;

    // Session OTP first (works for local + when DB phone format differs)
    $localOtp = $_SESSION['local_otp'] ?? null;
    if (
        is_array($localOtp)
        && ($localOtp['phone'] ?? '') === $phone
        && (string)($localOtp['otp_code'] ?? '') === $otp
        && (int)($localOtp['verified'] ?? 1) === 0
        && strtotime((string)($localOtp['expires_at'] ?? '1970-01-01')) >= time()
    ) {
        $_SESSION['local_otp']['verified'] = 1;
        $verified = true;
        $user = [
            'id' => (int)($_SESSION['user_id'] ?? 9999),
            'first_name' => $firstName !== '' ? $firstName : 'User',
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone,
        ];
    }

    try {
        $db = pdm_get_db();

        if (!$verified) {
            $stmt = $db->prepare('SELECT * FROM phone_otps WHERE phone = ? AND otp_code = ? AND verified = 0 AND expires_at >= NOW() ORDER BY id DESC LIMIT 1');
            $stmt->execute([$phone, $otp]);
            $otpRecord = $stmt->fetch();

            if (!$otpRecord && $phoneRaw !== $phone) {
                $stmt->execute([$phoneRaw, $otp]);
                $otpRecord = $stmt->fetch();
            }

            if (!$otpRecord) {
                echo json_encode(['success' => false, 'error' => 'Invalid or expired OTP. Please try again.']);
                exit;
            }

            $updateOtp = $db->prepare('UPDATE phone_otps SET verified = 1 WHERE id = ?');
            $updateOtp->execute([$otpRecord['id']]);
            $verified = true;
        }

        $userStmt = $db->prepare('SELECT * FROM users WHERE phone = ? OR email = ?');
        $userStmt->execute([$phone, $email]);
        $dbUser = $userStmt->fetch();

        if (!$dbUser) {
            $insertUser = $db->prepare('INSERT INTO users (first_name, last_name, email, phone) VALUES (?, ?, ?, ?)');
            $insertUser->execute([
                $firstName !== '' ? $firstName : 'User',
                $lastName,
                $email,
                $phone,
            ]);
            $userId = (int)$db->lastInsertId();
            $user = [
                'id' => $userId,
                'first_name' => $firstName !== '' ? $firstName : 'User',
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
            ];
        } else {
            $user = $dbUser;
            $updateNeeded = false;
            $updates = [];
            $params = [];

            if ($firstName !== '' && ($user['first_name'] ?? '') !== $firstName) {
                $updates[] = 'first_name = ?';
                $params[] = $firstName;
                $user['first_name'] = $firstName;
                $updateNeeded = true;
            }
            if ($lastName !== '' && ($user['last_name'] ?? '') !== $lastName) {
                $updates[] = 'last_name = ?';
                $params[] = $lastName;
                $user['last_name'] = $lastName;
                $updateNeeded = true;
            }
            if ($phone !== '' && ($user['phone'] ?? '') !== $phone) {
                $updates[] = 'phone = ?';
                $params[] = $phone;
                $user['phone'] = $phone;
                $updateNeeded = true;
            }
            if ($updateNeeded) {
                $params[] = $user['id'];
                $updateUserStmt = $db->prepare('UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = ?');
                $updateUserStmt->execute($params);
            }
        }
    } catch (Exception $dbEx) {
        if (!$verified) {
            echo json_encode(['success' => false, 'error' => 'Invalid or expired OTP. Please try again.']);
            exit;
        }
        if (!$user) {
            $user = [
                'id' => (int)($_SESSION['user_id'] ?? 9999),
                'first_name' => $firstName !== '' ? $firstName : 'User',
                'last_name' => $lastName,
                'email' => $email,
                'phone' => $phone,
            ];
        }
    }

    if ($verified && $user) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_phone'] = $user['phone'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_first_name'] = $user['first_name'];
        $_SESSION['user_last_name'] = $user['last_name'] ?? '';
        $_SESSION['verified_phone'] = true;
        setcookie('pdm_logged_in', '1', time() + (86400 * 30), '/');

        $draft = null;
        try {
            if ($db) {
                $draftStmt = $db->prepare('SELECT form_data FROM draft_requirements WHERE user_id = ? ORDER BY id DESC LIMIT 1');
                $draftStmt->execute([$user['id']]);
                $draftRecord = $draftStmt->fetch();
                if ($draftRecord) {
                    $draft = json_decode($draftRecord['form_data'], true);
                }
            }
        } catch (Exception $dbEx) {
            if (pdm_is_local()) {
                $draftFile = __DIR__ . '/data/draft_requirements.json';
                if (file_exists($draftFile)) {
                    $drafts = json_decode(file_get_contents($draftFile), true) ?: [];
                    if (isset($drafts[$user['id']])) {
                        $draft = $drafts[$user['id']]['form_data'];
                    }
                }
            }
        }

        echo json_encode([
            'success' => true,
            'message' => 'Phone verified and account created successfully!',
            'user' => [
                'id' => $user['id'],
                'first_name' => $user['first_name'],
                'last_name' => $user['last_name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
            ],
            'draft' => $draft,
        ]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Verification failed: ' . $e->getMessage()]);
}
