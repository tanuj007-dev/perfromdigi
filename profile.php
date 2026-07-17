<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

if (empty($_SESSION['verified_phone']) || !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userFirstName = $_SESSION['user_first_name'] ?? 'User';
$userLastName = $_SESSION['user_last_name'] ?? '';
$userEmail = $_SESSION['user_email'] ?? '';
$userPhone = $_SESSION['user_phone'] ?? '';
$userId = $_SESSION['user_id'];
$fullName = trim($userFirstName . ' ' . $userLastName);
$initials = strtoupper(substr($userFirstName, 0, 1) . substr(($userLastName !== '' ? $userLastName : 'U'), 0, 1));
$userCode = 'USR_' . (int)$userId;

$draftStep = 1;
$hasDraft = false;
$draftType = '';
$updatedAt = '';
$totalSteps = 4;
$activeTab = $_GET['tab'] ?? 'account';
if (!in_array($activeTab, ['account', 'requirements'], true)) {
    $activeTab = 'account';
}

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
        $updatedAt = date('M j, Y · g:i A', strtotime($draftRecord['updated_at']));
    }
} catch (Exception $e) {
    if (function_exists('pdm_is_local') && pdm_is_local()) {
        $draftFile = __DIR__ . '/data/draft_requirements.json';
        if (file_exists($draftFile)) {
            $drafts = json_decode(file_get_contents($draftFile), true) ?: [];
            if (isset($drafts[$userId])) {
                $hasDraft = true;
                $entry = $drafts[$userId];
                $draftType = $entry['form_type'] ?? 'Requirement';
                $draftData = $entry['form_data'] ?? [];
                $draftStep = (int)($draftData['current_draft_step'] ?? 1);
                $updatedAt = !empty($entry['updated_at'])
                    ? date('M j, Y · g:i A', strtotime($entry['updated_at']))
                    : 'Recently';
            }
        }
    }
}

$progressPct = max(8, min(100, (int)round(($draftStep / $totalSteps) * 100)));
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-IN" lang="en-IN">
<head>
  <title>My Account - PerformDigi Monetize</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="sass/main.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="images/fav.jpeg">
  <style>
    :root {
      --navy: #053c7d;
      --orange: #ff8500;
      --ink: #111827;
      --muted: #6b7280;
      --line: #e5e7eb;
      --soft: #f3f4f6;
      --card: #ffffff;
      --radius: 18px;
    }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      background: #f3f5f8;
      min-height: 100vh;
      color: var(--ink);
    }
    body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
      font-family: 'Plus Jakarta Sans', sans-serif !important;
    }
    .account-wrap {
      max-width: 1120px;
      margin: 0 auto;
      padding: 28px 16px 48px;
    }
    .account-title {
      margin: 0 0 18px;
      font-size: 1.55rem;
      font-weight: 800;
      color: var(--ink);
      letter-spacing: -0.02em;
    }
    .account-layout {
      display: grid;
      grid-template-columns: 270px 1fr;
      gap: 18px;
      align-items: start;
    }
    @media (max-width: 900px) {
      .account-layout { grid-template-columns: 1fr; }
    }
    .card {
      background: var(--card);
      border: 1px solid rgba(17,24,39,0.06);
      border-radius: var(--radius);
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
    }
    .sidebar-card { padding: 18px 16px; }
    .side-profile {
      text-align: center;
      padding: 8px 6px 16px;
      border-bottom: 1px solid var(--line);
      margin-bottom: 12px;
    }
    .side-avatar {
      width: 78px;
      height: 78px;
      margin: 0 auto 10px;
      border-radius: 50%;
      background: linear-gradient(145deg, #053c7d, #0a5fb8);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.45rem;
      font-weight: 800;
      position: relative;
      box-shadow: 0 8px 20px rgba(5,60,125,0.25);
    }
    .side-avatar .cam {
      position: absolute;
      right: -2px;
      bottom: -2px;
      width: 26px;
      height: 26px;
      border-radius: 50%;
      background: #fff;
      border: 1px solid var(--line);
      color: var(--navy);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.7rem;
    }
    .side-name {
      margin: 0;
      font-size: 1rem;
      font-weight: 800;
      color: var(--ink);
      text-transform: lowercase;
    }
    .side-email {
      margin: 3px 0 0;
      font-size: 0.8rem;
      color: var(--muted);
      word-break: break-all;
    }
    .side-nav {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .side-nav a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 11px 12px;
      border-radius: 12px;
      text-decoration: none;
      color: #374151;
      font-size: 0.9rem;
      font-weight: 650;
      transition: 0.18s ease;
    }
    .side-nav a i { width: 18px; text-align: center; color: #6b7280; }
    .side-nav a:hover { background: #f3f6fb; color: var(--navy); }
    .side-nav a.active {
      background: rgba(5,60,125,0.08);
      color: var(--navy);
    }
    .side-nav a.active i { color: var(--navy); }
    .side-nav a.logout { color: #dc2626; margin-top: 6px; }
    .side-nav a.logout i { color: #dc2626; }
    .side-promo {
      margin-top: 14px;
      border-radius: 14px;
      padding: 14px;
      background: linear-gradient(145deg, #053c7d, #0a5fb8 70%, #ff8500);
      color: #fff;
    }
    .side-promo h4 {
      margin: 0 0 4px;
      font-size: 0.92rem;
      font-weight: 800;
    }
    .side-promo p {
      margin: 0 0 10px;
      font-size: 0.75rem;
      opacity: 0.9;
      line-height: 1.4;
    }
    .side-promo a {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #fff;
      color: var(--navy);
      text-decoration: none;
      font-size: 0.78rem;
      font-weight: 800;
      padding: 7px 11px;
      border-radius: 999px;
    }

    .main-col { display: flex; flex-direction: column; gap: 14px; }
    .top-tabs {
      display: flex;
      gap: 6px;
      padding: 8px;
      overflow-x: auto;
    }
    .top-tabs a {
      text-decoration: none;
      white-space: nowrap;
      padding: 9px 14px;
      border-radius: 999px;
      font-size: 0.86rem;
      font-weight: 700;
      color: #4b5563;
    }
    .top-tabs a.active {
      background: var(--navy);
      color: #fff;
    }
    .panel {
      padding: 18px 18px 16px;
    }
    .panel-head {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 14px;
    }
    .panel-head h2 {
      margin: 0;
      font-size: 1.05rem;
      font-weight: 800;
      color: var(--ink);
    }
    .panel-head p {
      margin: 3px 0 0;
      font-size: 0.8rem;
      color: var(--muted);
    }
    .btn-edit, .btn-primary, .btn-ghost {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      border-radius: 10px;
      padding: 8px 12px;
      font-size: 0.82rem;
      font-weight: 750;
      text-decoration: none;
      border: none;
      cursor: pointer;
      transition: 0.18s ease;
    }
    .btn-edit {
      background: #eef3fb;
      color: var(--navy);
    }
    .btn-edit:hover { background: #e4ecf8; color: var(--navy); }
    .btn-primary {
      background: var(--navy);
      color: #fff;
    }
    .btn-primary:hover { background: #042f63; color: #fff; }
    .btn-ghost {
      background: #fff;
      border: 1px solid var(--line);
      color: #374151;
    }

    .account-photo-row {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px;
      background: #f8fafc;
      border: 1px solid var(--line);
      border-radius: 14px;
      margin-bottom: 14px;
    }
    .account-photo-row .big-avatar {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: linear-gradient(145deg, #053c7d, #0a5fb8);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      font-weight: 800;
      flex-shrink: 0;
    }
    .account-photo-row .meta strong {
      display: block;
      font-size: 0.9rem;
      margin-bottom: 2px;
    }
    .account-photo-row .meta span {
      font-size: 0.75rem;
      color: var(--muted);
    }

    .fields-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    @media (max-width: 680px) {
      .fields-grid { grid-template-columns: 1fr; }
    }
    .field {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }
    .field label {
      font-size: 0.75rem;
      font-weight: 700;
      color: #4b5563;
      margin: 0;
    }
    .field .readonly {
      background: #f3f4f6;
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      padding: 10px 12px;
      font-size: 0.9rem;
      font-weight: 650;
      color: var(--ink);
      min-height: 42px;
      display: flex;
      align-items: center;
      word-break: break-word;
    }
    .field.span-2 { grid-column: 1 / -1; }

    .draft-box {
      border: 1px solid rgba(255,133,0,0.22);
      background: linear-gradient(180deg, rgba(255,133,0,0.07), #fff 55%);
      border-radius: 14px;
      padding: 14px;
    }
    .draft-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(255,133,0,0.14);
      color: #c96400;
      font-size: 0.7rem;
      font-weight: 800;
      letter-spacing: 0.03em;
      text-transform: uppercase;
      padding: 4px 8px;
      border-radius: 999px;
      margin-bottom: 8px;
    }
    .draft-box h3 {
      margin: 0 0 10px;
      font-size: 0.98rem;
      font-weight: 800;
      color: var(--ink);
      line-height: 1.35;
    }
    .draft-stats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-bottom: 12px;
    }
    @media (max-width: 520px) {
      .draft-stats { grid-template-columns: 1fr; }
    }
    .stat {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 10px;
      padding: 9px 10px;
    }
    .stat small {
      display: block;
      font-size: 0.68rem;
      font-weight: 750;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: 0.03em;
      margin-bottom: 2px;
    }
    .stat strong {
      font-size: 0.84rem;
      font-weight: 750;
    }
    .progress-label {
      display: flex;
      justify-content: space-between;
      font-size: 0.76rem;
      color: var(--muted);
      font-weight: 700;
      margin-bottom: 6px;
    }
    .progress-track {
      height: 8px;
      background: #eceff3;
      border-radius: 999px;
      overflow: hidden;
      margin-bottom: 12px;
    }
    .progress-fill {
      height: 100%;
      width: <?= (int)$progressPct ?>%;
      background: linear-gradient(90deg, #ff8500, #ffb347);
      border-radius: 999px;
    }
    .empty {
      text-align: center;
      padding: 26px 12px 18px;
    }
    .empty i {
      width: 48px;
      height: 48px;
      border-radius: 14px;
      background: #eef3fb;
      color: var(--navy);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 10px;
    }
    .empty p {
      margin: 0 0 12px;
      color: var(--muted);
      font-size: 0.88rem;
    }
    .verified-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: rgba(16,185,129,0.12);
      color: #059669;
      font-size: 0.72rem;
      font-weight: 750;
      padding: 3px 8px;
      border-radius: 999px;
      margin-top: 6px;
    }
  </style>
</head>
<body>
  <?php include 'top-header.php'; ?>
  <?php include 'header.php'; ?>

  <div class="account-wrap">
    <h1 class="account-title">My Account</h1>

    <div class="account-layout">
      <!-- Sidebar -->
      <aside class="card sidebar-card">
        <div class="side-profile">
          <div class="side-avatar">
            <?= htmlspecialchars($initials) ?>
            <span class="cam" title="Verified account"><i class="fas fa-check"></i></span>
          </div>
          <h3 class="side-name"><?= htmlspecialchars($fullName !== '' ? $fullName : 'User') ?></h3>
          <p class="side-email"><?= htmlspecialchars($userEmail !== '' ? $userEmail : 'No email') ?></p>
          <div class="verified-pill"><i class="fas fa-shield-alt"></i> Phone verified</div>
        </div>

        <nav class="side-nav">
          <a href="profile.php?tab=account" class="<?= $activeTab === 'account' ? 'active' : '' ?>">
            <i class="fas fa-user"></i> Account Details
          </a>
          <a href="profile.php?tab=requirements" class="<?= $activeTab === 'requirements' ? 'active' : '' ?>">
            <i class="fas fa-file-alt"></i> My Requirements
          </a>
          <a href="requirements.php">
            <i class="fas fa-plus-circle"></i> New Requirement
          </a>
          <a href="logout.php" class="logout">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        </nav>

        <div class="side-promo">
          <h4>Need a new project?</h4>
          <p>Submit website or ecommerce requirements in a few guided steps.</p>
          <a href="requirements.php">Start now <i class="fas fa-arrow-right"></i></a>
        </div>
      </aside>

      <!-- Main -->
      <div class="main-col">
        <div class="card top-tabs">
          <a href="profile.php?tab=account" class="<?= $activeTab === 'account' ? 'active' : '' ?>">Account Details</a>
          <a href="profile.php?tab=requirements" class="<?= $activeTab === 'requirements' ? 'active' : '' ?>">My Requirements</a>
        </div>

        <?php if ($activeTab === 'account'): ?>
        <section class="card panel">
          <div class="panel-head">
            <div>
              <h2>Account Information</h2>
              <p>Your verified account details used for requirements and communication.</p>
            </div>
            <a href="requirements.php" class="btn-edit"><i class="fas fa-pencil-alt"></i> Continue form</a>
          </div>

          <div class="account-photo-row">
            <div class="big-avatar"><?= htmlspecialchars($initials) ?></div>
            <div class="meta">
              <strong>Profile</strong>
              <span>Verified via mobile OTP · Account ID <?= htmlspecialchars($userCode) ?></span>
            </div>
          </div>

          <div class="fields-grid">
            <div class="field">
              <label>Full Name</label>
              <div class="readonly"><?= htmlspecialchars($fullName !== '' ? $fullName : '—') ?></div>
            </div>
            <div class="field">
              <label>Email Address</label>
              <div class="readonly"><?= htmlspecialchars($userEmail !== '' ? $userEmail : '—') ?></div>
            </div>
            <div class="field">
              <label>Phone Number</label>
              <div class="readonly"><?= htmlspecialchars($userPhone !== '' ? $userPhone : '—') ?></div>
            </div>
            <div class="field">
              <label>User ID</label>
              <div class="readonly"><?= htmlspecialchars($userCode) ?></div>
            </div>
            <div class="field">
              <label>Role</label>
              <div class="readonly">Customer</div>
            </div>
            <div class="field">
              <label>Status</label>
              <div class="readonly">Active · Phone verified</div>
            </div>
          </div>
        </section>

        <section class="card panel">
          <div class="panel-head">
            <div>
              <h2>My Requirements</h2>
              <p>Track and continue your saved requirement drafts.</p>
            </div>
            <a href="profile.php?tab=requirements" class="btn-ghost">View all <i class="fas fa-arrow-right"></i></a>
          </div>

          <?php if ($hasDraft): ?>
          <div class="draft-box">
            <div class="draft-badge"><i class="fas fa-bookmark"></i> Saved draft</div>
            <h3><?= htmlspecialchars($draftType !== '' ? $draftType : 'Requirement draft') ?></h3>
            <div class="draft-stats">
              <div class="stat">
                <small>Last saved</small>
                <strong><?= htmlspecialchars($updatedAt) ?></strong>
              </div>
              <div class="stat">
                <small>Current step</small>
                <strong>Step <?= (int)$draftStep ?> of <?= (int)$totalSteps ?></strong>
              </div>
            </div>
            <div class="progress-label"><span>Progress</span><span><?= (int)$progressPct ?>%</span></div>
            <div class="progress-track"><div class="progress-fill"></div></div>
            <a href="requirements.php" class="btn-primary"><i class="fas fa-play"></i> Continue form</a>
          </div>
          <?php else: ?>
          <div class="empty">
            <i class="fas fa-folder-open"></i>
            <p>No saved requirement drafts yet.</p>
            <a href="requirements.php" class="btn-primary"><i class="fas fa-plus"></i> Start new requirement</a>
          </div>
          <?php endif; ?>
        </section>

        <?php else: ?>
        <section class="card panel">
          <div class="panel-head">
            <div>
              <h2>My Requirements</h2>
              <p>Track and manage your requirement submissions and drafts.</p>
            </div>
            <a href="requirements.php" class="btn-primary"><i class="fas fa-plus"></i> New</a>
          </div>

          <?php if ($hasDraft): ?>
          <div class="draft-box">
            <div class="draft-badge"><i class="fas fa-bookmark"></i> Saved draft</div>
            <h3><?= htmlspecialchars($draftType !== '' ? $draftType : 'Requirement draft') ?></h3>
            <div class="draft-stats">
              <div class="stat">
                <small>Last saved</small>
                <strong><?= htmlspecialchars($updatedAt) ?></strong>
              </div>
              <div class="stat">
                <small>Current step</small>
                <strong>Step <?= (int)$draftStep ?> of <?= (int)$totalSteps ?></strong>
              </div>
            </div>
            <div class="progress-label"><span>Progress</span><span><?= (int)$progressPct ?>%</span></div>
            <div class="progress-track"><div class="progress-fill"></div></div>
            <a href="requirements.php" class="btn-primary"><i class="fas fa-play"></i> Continue form</a>
          </div>
          <?php else: ?>
          <div class="empty">
            <i class="fas fa-folder-open"></i>
            <p>You don’t have any saved drafts yet.</p>
            <a href="requirements.php" class="btn-primary"><i class="fas fa-plus"></i> Start new requirement</a>
          </div>
          <?php endif; ?>
        </section>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
