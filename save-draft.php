<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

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

// Ensure user is verified and logged in
$userId = $_SESSION['user_id'] ?? null;
if ($userId === null) {
    echo json_encode(['success' => false, 'error' => 'Please verify your phone number first to save a draft.']);
    exit;
}

$formType = trim((string)($_POST['form_type'] ?? 'General Requirement'));
// We expect the entire form post parameters to be saved in draft_data except sensitive/unnecessary parameters
$formData = $_POST;
unset($formData['pdm_captcha_token'], $formData['g-recaptcha-response'], $formData['static_human_check']);

try {
    try {
        $db = pdm_get_db();

        // Check if draft already exists for this user and form type
        $stmt = $db->prepare('SELECT id FROM draft_requirements WHERE user_id = ? AND form_type = ? ORDER BY id DESC LIMIT 1');
        $stmt->execute([$userId, $formType]);
        $existing = $stmt->fetch();

        $jsonData = json_encode($formData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        if ($existing) {
            // Update existing draft
            $updateStmt = $db->prepare('UPDATE draft_requirements SET form_data = ?, updated_at = NOW() WHERE id = ?');
            $updateStmt->execute([$jsonData, $existing['id']]);
            $draftId = $existing['id'];
        } else {
            // Create new draft
            $insertStmt = $db->prepare('INSERT INTO draft_requirements (user_id, form_type, form_data) VALUES (?, ?, ?)');
            $insertStmt->execute([$userId, $formType, $jsonData]);
            $draftId = $db->lastInsertId();
        }
    } catch (Exception $dbEx) {
        if (pdm_is_local()) {
            // Fallback: save to local JSON file
            $dataDir = __DIR__ . '/data';
            if (!is_dir($dataDir)) {
                mkdir($dataDir, 0755, true);
            }
            $draftFile = $dataDir . '/draft_requirements.json';
            $drafts = [];
            if (file_exists($draftFile)) {
                $drafts = json_decode(file_get_contents($draftFile), true) ?: [];
            }
            $drafts[$userId] = [
                'form_type' => $formType,
                'form_data' => $formData,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            file_put_contents($draftFile, json_encode($drafts, JSON_PRETTY_PRINT));
            $draftId = 'local_' . $userId;
        } else {
            throw $dbEx;
        }
    }

    echo json_encode([
        'success' => true,
        'message' => 'Draft saved successfully!',
        'draft_id' => $draftId
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Failed to save draft: ' . $e->getMessage()]);
}
