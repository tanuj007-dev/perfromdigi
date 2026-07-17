<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

// Redirect if not logged in
if (empty($_SESSION['verified_phone']) || !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userFirstName = $_SESSION['user_first_name'] ?? 'User';
$userLastName = $_SESSION['user_last_name'] ?? '';
$userEmail = $_SESSION['user_email'] ?? '';
$userPhone = $_SESSION['user_phone'] ?? '';
$userId = $_SESSION['user_id'];

// Check if user has a draft
$draftStep = 1;
$hasDraft = false;
$draftType = '';
try {
    $db = pdm_get_db();
    $draftStmt = $db->prepare('SELECT form_data, form_type, updated_at FROM draft_requirements WHERE user_id = ? ORDER BY id DESC LIMIT 1');
    $draftStmt->execute([$userId]);
    $draftRecord = $draftStmt->fetch();
    
    if ($draftRecord) {
        $hasDraft = true;
        $draftType = $draftRecord['form_type'];
        $draftData = json_decode($draftRecord['form_data'], true);
        if (isset($draftData['current_draft_step'])) {
            $draftStep = (int)$draftData['current_draft_step'];
        }
        $updatedAt = date('F j, Y g:i A', strtotime($draftRecord['updated_at']));
    }
} catch (Exception $e) {
    // Silent
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-IN" lang="en-IN">

<head>
  <title>My Profile - PerformDigi Monetize</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="sass/main.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body {
        
        background: linear-gradient(135deg, #f5f8fc 0%, #fdf9f5 50%, #f5f7fc 100%);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    .profile-container {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 60px 20px;
    }
    .profile-box {
        background: #fff;
        padding: 40px 50px;
        border-radius: 20px;
        box-shadow: 0 8px 40px rgba(5,60,125,0.10);
        width: 100%;
        max-width: 600px;
        border-top: 4px solid #ff8500;
        margin-bottom: 30px;
    }
    .profile-title {
        color: #053c7d;
        font-weight: 800;
        font-size: 26px;
        margin-bottom: 25px;
        border-bottom: 2px solid #eee;
        padding-bottom: 15px;
    }
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f5f5f5;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-weight: 600;
        color: #555;
    }
    .detail-val {
        color: #222;
        font-weight: 500;
    }
    .btn-action {
        background: linear-gradient(90deg, #053c7d, #0e5db8);
        color: #fff;
        border: none;
        padding: 12px 24px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        transition: 0.3s;
    }
    .btn-action:hover {
        background: linear-gradient(90deg, #ff8500, #ffaa00);
        color: white;
    }
    .draft-box {
        background: rgba(255,133,0,0.05);
        border: 2px dashed #ff8500;
        padding: 20px;
        border-radius: 12px;
        margin-top: 25px;
        text-align: center;
    }
    .draft-title {
        color: #ff8500;
        font-weight: 700;
        margin-bottom: 10px;
        font-size: 18px;
    }
  </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
</head>
<body>
  <?php include 'top-header.php'; ?>
  <?php include 'header.php'; ?>

  <div class="profile-container">
      <div class="profile-box">
          <h2 class="profile-title"><i class="fas fa-user-circle"></i> My Profile</h2>
          
          <div class="detail-row">
              <span class="detail-label">First Name</span>
              <span class="detail-val"><?= htmlspecialchars($userFirstName) ?></span>
          </div>
          <div class="detail-row">
              <span class="detail-label">Last Name</span>
              <span class="detail-val"><?= htmlspecialchars($userLastName ?: 'N/A') ?></span>
          </div>
          <div class="detail-row">
              <span class="detail-label">Email Address</span>
              <span class="detail-val"><?= htmlspecialchars($userEmail) ?></span>
          </div>
          <div class="detail-row">
              <span class="detail-label">Phone Number</span>
              <span class="detail-val"><?= htmlspecialchars($userPhone) ?></span>
          </div>

          <div style="margin-top: 30px; text-align: center;">
              <a href="logout.php" class="btn-action" style="background: #f5f5f5; color: #555;"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
      </div>

      <div class="profile-box">
          <h2 class="profile-title"><i class="fas fa-file-alt"></i> My Requirements</h2>
          
          <?php if ($hasDraft): ?>
          <div class="draft-box">
              <div class="draft-title">You have a saved draft!</div>
              <p style="font-size: 14px; color: #555;">Form Type: <strong><?= htmlspecialchars($draftType) ?></strong></p>
              <p style="font-size: 14px; color: #555;">Last Saved: <strong><?= htmlspecialchars($updatedAt) ?></strong></p>
              <p style="font-size: 14px; color: #555; margin-bottom: 20px;">You are currently on <strong>Step <?= $draftStep ?></strong>.</p>
              
              <a href="requirements.php" class="btn-action"><i class="fas fa-play"></i> Continue Requirement Form</a>
          </div>
          <?php else: ?>
          <div style="text-align: center; padding: 20px;">
              <p style="color: #777; margin-bottom: 20px;">You do not have any saved requirement drafts yet.</p>
              <a href="requirements.php" class="btn-action"><i class="fas fa-plus"></i> Start New Requirement</a>
          </div>
          <?php endif; ?>
      </div>
  </div>

  <?php include 'footer.php'; ?>

</body>
</html>
