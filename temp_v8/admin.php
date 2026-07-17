<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

// ─── Simple admin authentication ─────────────────────────────────────────────
// Change these credentials in production
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'performdigi@2024');

session_start();

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $u = trim((string)($_POST['username'] ?? ''));
    $p = trim((string)($_POST['password'] ?? ''));
    if ($u === ADMIN_USER && $p === ADMIN_PASS) {
        $_SESSION['pdm_admin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $loginError = 'Invalid username or password.';
    }
}

if (isset($_POST['admin_logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Handle status update
if (isset($_POST['update_status']) && isset($_SESSION['pdm_admin'])) {
    $targetId  = (string)($_POST['entry_id'] ?? '');
    $newStatus = (string)($_POST['new_status'] ?? '');
    $dataFile  = __DIR__ . '/data/requirements.json';
    if (file_exists($dataFile)) {
        $entries = json_decode(file_get_contents($dataFile) ?: '[]', true) ?: [];
        foreach ($entries as &$entry) {
            if (($entry['id'] ?? '') === $targetId) {
                $entry['status'] = htmlspecialchars(strip_tags($newStatus));
                break;
            }
        }
        unset($entry);
        file_put_contents($dataFile, json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    header('Location: admin.php#entry-' . urlencode($targetId));
    exit;
}

// Handle delete
if (isset($_POST['delete_entry']) && isset($_SESSION['pdm_admin'])) {
    $targetId = (string)($_POST['entry_id'] ?? '');
    $dataFile = __DIR__ . '/data/requirements.json';
    if (file_exists($dataFile)) {
        $entries = json_decode(file_get_contents($dataFile) ?: '[]', true) ?: [];
        $entries = array_filter($entries, fn($e) => ($e['id'] ?? '') !== $targetId);
        $entries = array_values($entries);
        file_put_contents($dataFile, json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    header('Location: admin.php');
    exit;
}

// Load submissions
$dataFile    = __DIR__ . '/data/requirements.json';
$submissions = [];
if (file_exists($dataFile)) {
    $raw         = file_get_contents($dataFile);
    $submissions = $raw ? (json_decode($raw, true) ?: []) : [];
}

$isLoggedIn = isset($_SESSION['pdm_admin']) && $_SESSION['pdm_admin'] === true;

// Filter
$filterType   = (string)($_GET['type'] ?? '');
$filterStatus = (string)($_GET['status'] ?? '');
$searchQuery  = strtolower(trim((string)($_GET['q'] ?? '')));

$filtered = $submissions;
if ($filterType !== '') {
    $filtered = array_filter($filtered, fn($e) => ($e['form_type'] ?? '') === $filterType);
}
if ($filterStatus !== '') {
    $filtered = array_filter($filtered, fn($e) => ($e['status'] ?? '') === $filterStatus);
}
if ($searchQuery !== '') {
    $filtered = array_filter($filtered, function ($e) use ($searchQuery) {
        $haystack = strtolower(implode(' ', [
            $e['fullName'] ?? '', $e['email'] ?? '', $e['phone'] ?? '',
            $e['company'] ?? '', $e['form_type'] ?? '', $e['details'] ?? ''
        ]));
        return str_contains($haystack, $searchQuery);
    });
}
$filtered = array_values($filtered);

$totalAll     = count($submissions);
$totalWebsite = count(array_filter($submissions, fn($e) => ($e['form_type'] ?? '') === 'Website Requirement'));
$totalRazor   = count(array_filter($submissions, fn($e) => ($e['form_type'] ?? '') === 'Razor Pay & Shipping Requirement'));
$totalNew     = count(array_filter($submissions, fn($e) => ($e['status'] ?? '') === 'New'));

function statusBadge(string $status): string
{
    $map = [
        'New'         => ['bg' => '#ff8500', 'label' => 'New'],
        'In Progress' => ['bg' => '#053c7d', 'label' => 'In Progress'],
        'Completed'   => ['bg' => '#198754', 'label' => 'Completed'],
        'On Hold'     => ['bg' => '#6c757d', 'label' => 'On Hold'],
    ];
    $s    = $map[$status] ?? ['bg' => '#aaa', 'label' => htmlspecialchars($status)];
    return '<span style="background:' . $s['bg'] . ';color:#fff;padding:3px 12px;border-radius:20px;font-size:12px;font-weight:600;">' . $s['label'] . '</span>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Requirements Admin — PerformDigi</title>
  <link rel="icon" type="image/x-icon" href="images/fav.jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --blue:   #053c7d;
      --orange: #ff8500;
      --light:  #f4f6fb;
      --white:  #ffffff;
      --border: #e8ecf4;
      --text:   #2d3142;
      --muted:  #6b7280;
      --green:  #198754;
      --red:    #dc3545;
      --shadow: 0 4px 20px rgba(5,60,125,0.08);
    }
    body {  background: var(--light); color: var(--text); min-height: 100vh; }

    /* ── Login Page ── */
    .login-wrapper {
      min-height: 100vh; display: flex; align-items: center; justify-content: center;
      background: linear-gradient(135deg, #053c7d 0%, #0a5aad 50%, #ff8500 100%);
      position: relative; overflow: hidden;
    }
    .login-wrapper::before {
      content: ''; position: absolute; width: 500px; height: 500px; border-radius: 50%;
      background: rgba(255,255,255,0.05); top: -200px; right: -150px;
    }
    .login-wrapper::after {
      content: ''; position: absolute; width: 300px; height: 300px; border-radius: 50%;
      background: rgba(255,255,255,0.04); bottom: -100px; left: -100px;
    }
    .login-card {
      background: #fff; border-radius: 20px; padding: 50px 45px; width: 420px;
      box-shadow: 0 25px 60px rgba(0,0,0,0.2); position: relative; z-index: 1;
    }
    .login-logo { text-align: center; margin-bottom: 30px; }
    .login-logo img { height: 50px; }
    .login-logo h2 { color: var(--blue); font-size: 22px; font-weight: 800; margin-top: 12px; }
    .login-logo p  { color: var(--muted); font-size: 14px; margin-top: 4px; }
    .login-field { margin-bottom: 20px; }
    .login-field label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 7px; }
    .login-field input {
      width: 100%; padding: 12px 16px; border: 2px solid var(--border); border-radius: 10px;
      font-size: 15px;  outline: none; transition: 0.2s;
    }
    .login-field input:focus { border-color: var(--orange); }
    .login-btn {
      width: 100%; padding: 14px; background: linear-gradient(135deg, var(--blue), var(--orange));
      color: #fff; border: none; border-radius: 10px; font-size: 16px; font-weight: 700;
      cursor: pointer;  transition: 0.2s;
    }
    .login-btn:hover { opacity: 0.9; transform: translateY(-1px); }
    .login-error { background: #fff3cd; border: 1px solid #ffc107; color: #856404; padding: 10px 14px; border-radius: 8px; font-size: 14px; margin-bottom: 18px; }

    /* ── Sidebar & Layout ── */
    .admin-layout { display: flex; min-height: 100vh; }
    .sidebar {
      width: 260px; background: var(--blue); flex-shrink: 0; display: flex;
      flex-direction: column; padding: 0 0 20px; position: sticky; top: 0; height: 100vh; overflow-y: auto;
    }
    .sidebar-brand { padding: 28px 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
    .sidebar-brand .brand-name { color: #fff; font-size: 18px; font-weight: 800; }
    .sidebar-brand .brand-sub  { color: rgba(255,255,255,0.6); font-size: 12px; }
    .sidebar-brand .brand-badge { display: inline-block; background: var(--orange); color: #fff; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; margin-top: 6px; }
    .sidebar-nav { padding: 20px 14px; flex: 1; }
    .sidebar-nav .nav-section { font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.4); letter-spacing: 1px; text-transform: uppercase; padding: 0 10px; margin: 16px 0 8px; }
    .nav-link {
      display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 10px;
      color: rgba(255,255,255,0.75); text-decoration: none; font-size: 14px; font-weight: 500;
      transition: 0.2s; cursor: pointer; border: none; background: none; width: 100%; text-align: left;
    }
    .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.12); color: #fff; }
    .nav-link i { width: 18px; }
    .sidebar-stats { margin: 0 14px 10px; }
    .stat-pill {
      background: rgba(255,255,255,0.08); border-radius: 10px; padding: 12px 14px;
      margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;
    }
    .stat-pill span { color: rgba(255,255,255,0.7); font-size: 13px; }
    .stat-pill strong { color: #fff; font-size: 16px; }
    .sidebar-logout { padding: 0 14px; }

    /* ── Main Content ── */
    .main-content { flex: 1; padding: 32px; overflow-x: auto; }
    .page-title { font-size: 26px; font-weight: 800; color: var(--blue); margin-bottom: 4px; }
    .page-subtitle { color: var(--muted); font-size: 14px; margin-bottom: 28px; }

    /* ── Stats Cards ── */
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 28px; }
    .stat-card {
      background: #fff; border-radius: 16px; padding: 24px; box-shadow: var(--shadow);
      display: flex; align-items: center; gap: 16px; position: relative; overflow: hidden;
    }
    .stat-card::after {
      content: ''; position: absolute; right: -20px; top: -20px; width: 90px; height: 90px;
      border-radius: 50%; background: rgba(255,133,0,0.06);
    }
    .stat-icon {
      width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center;
      justify-content: center; font-size: 22px; flex-shrink: 0;
    }
    .stat-icon.orange { background: rgba(255,133,0,0.12); color: var(--orange); }
    .stat-icon.blue   { background: rgba(5,60,125,0.1);   color: var(--blue); }
    .stat-icon.green  { background: rgba(25,135,84,0.1);  color: var(--green); }
    .stat-icon.red    { background: rgba(220,53,69,0.1);  color: var(--red); }
    .stat-label { color: var(--muted); font-size: 13px; margin-bottom: 4px; }
    .stat-value { font-size: 28px; font-weight: 800; color: var(--text); line-height: 1; }

    /* ── Toolbar ── */
    .toolbar {
      background: #fff; border-radius: 14px; padding: 18px 20px; margin-bottom: 20px;
      display: flex; gap: 14px; align-items: center; flex-wrap: wrap; box-shadow: var(--shadow);
    }
    .toolbar input[type=text] {
      flex: 1; min-width: 200px; padding: 10px 16px; border: 2px solid var(--border);
      border-radius: 10px; font-size: 14px;  outline: none;
    }
    .toolbar input[type=text]:focus { border-color: var(--orange); }
    .toolbar select {
      padding: 10px 14px; border: 2px solid var(--border); border-radius: 10px; font-size: 14px;
       outline: none; background: #fff; cursor: pointer;
    }
    .toolbar select:focus { border-color: var(--orange); }
    .btn-filter {
      padding: 10px 20px; background: var(--orange); color: #fff; border: none; border-radius: 10px;
      font-size: 14px; font-weight: 600; cursor: pointer; 
    }
    .btn-clear {
      padding: 10px 16px; background: var(--light); color: var(--text); border: none; border-radius: 10px;
      font-size: 14px; font-weight: 500; cursor: pointer; 
      text-decoration: none; display: inline-flex; align-items: center;
    }

    /* ── Table ── */
    .table-card { background: #fff; border-radius: 16px; box-shadow: var(--shadow); overflow: hidden; }
    .table-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
    .table-header h3 { font-size: 16px; font-weight: 700; color: var(--text); }
    .table-header span { color: var(--muted); font-size: 13px; }
    table { width: 100%; border-collapse: collapse; }
    thead th {
      background: #f8f9fc; padding: 14px 16px; text-align: left; font-size: 12px;
      font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px;
      border-bottom: 1px solid var(--border);
    }
    tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
    tbody tr:hover { background: #fafbff; }
    tbody tr:last-child { border-bottom: none; }
    td { padding: 16px; font-size: 14px; vertical-align: top; }
    .td-name { font-weight: 600; color: var(--text); }
    .td-email { color: var(--muted); font-size: 13px; }
    .td-date { color: var(--muted); font-size: 13px; white-space: nowrap; }
    .td-type { font-size: 13px; }
    .type-badge-web { background: rgba(5,60,125,0.08); color: var(--blue); padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .type-badge-rzp { background: rgba(255,133,0,0.1); color: var(--orange); padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }

    /* ── Detail Panel ── */
    .detail-btn {
      background: none; border: none; color: var(--blue); cursor: pointer;
      font-size: 13px; font-weight: 600; display: flex; align-items: center; gap: 5px; padding: 5px 0;
    }
    .detail-btn:hover { color: var(--orange); }
    .detail-row { display: none; }
    .detail-row td { padding: 0 16px 16px; }
    .detail-box {
      background: #f8f9fc; border-radius: 12px; padding: 20px 24px; border-left: 4px solid var(--orange);
    }
    .detail-box pre {  font-size: 13px; color: #444; white-space: pre-wrap; line-height: 1.8; }
    .action-row { display: flex; gap: 10px; align-items: center; margin-top: 14px; flex-wrap: wrap; }
    .status-select {
      padding: 7px 12px; border: 2px solid var(--border); border-radius: 8px; font-size: 13px;
       outline: none;
    }
    .btn-update {
      padding: 7px 16px; background: var(--blue); color: #fff; border: none; border-radius: 8px;
      font-size: 13px; font-weight: 600; cursor: pointer; 
    }
    .btn-delete {
      padding: 7px 14px; background: #fff0f0; color: var(--red); border: 1px solid #ffc9c9;
      border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; 
    }
    .btn-delete:hover { background: var(--red); color: #fff; }

    /* ── Empty State ── */
    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-state i { font-size: 60px; color: #dde2f0; margin-bottom: 16px; }
    .empty-state h3 { color: var(--muted); font-size: 18px; font-weight: 600; }
    .empty-state p  { color: #aaa; font-size: 14px; margin-top: 6px; }

    @media (max-width: 768px) {
      .stats-grid { grid-template-columns: 1fr 1fr; }
      .sidebar { display: none; }
      .main-content { padding: 20px; }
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

<?php if (!$isLoggedIn): ?>
<!-- ──────────────── LOGIN PAGE ──────────────── -->
<div class="login-wrapper">
  <div class="login-card">
    <div class="login-logo">
      <img src="images/logo.png" alt="PerformDigi" onerror="this.style.display='none'">
      <h2>PerformDigi Admin</h2>
      <p>Requirements Management Panel</p>
    </div>
    <?php if ($loginError !== ''): ?>
    <div class="login-error"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($loginError) ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="login-field">
        <label for="login_user">Username</label>
        <input type="text" id="login_user" name="username" placeholder="Enter your username" required autocomplete="username">
      </div>
      <div class="login-field">
        <label for="login_pass">Password</label>
        <input type="password" id="login_pass" name="password" placeholder="Enter your password" required autocomplete="current-password">
      </div>
      <button type="submit" name="admin_login" class="login-btn"><i class="fas fa-sign-in-alt"></i> &nbsp;Sign In</button>
    </form>
  </div>
</div>

<?php else: ?>
<!-- ──────────────── ADMIN PANEL ──────────────── -->
<div class="admin-layout">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-name">PerformDigi</div>
      <div class="brand-sub">Admin Dashboard</div>
      <div class="brand-badge"><i class="fas fa-shield-alt"></i> Secured</div>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-section">Navigation</div>
      <a href="admin.php" class="nav-link active"><i class="fas fa-inbox"></i> All Submissions</a>
      <a href="admin.php?type=Website+Requirement" class="nav-link"><i class="fas fa-laptop-code"></i> Website Requirements</a>
      <a href="admin.php?type=Razor+Pay+%26+Shipping+Requirement" class="nav-link"><i class="fas fa-credit-card"></i> Payment & Shipping</a>
      <a href="admin.php?status=New" class="nav-link"><i class="fas fa-bell"></i> New Inquiries</a>
      <div class="nav-section">Quick Links</div>
      <a href="requirements.php" target="_blank" class="nav-link"><i class="fas fa-external-link-alt"></i> Requirements Form</a>
      <a href="index.php" target="_blank" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
    </nav>
    <div class="sidebar-stats">
      <div class="stat-pill"><span>Total Leads</span><strong><?= $totalAll ?></strong></div>
      <div class="stat-pill"><span>New / Unread</span><strong><?= $totalNew ?></strong></div>
      <div class="stat-pill"><span>Website Reqs</span><strong><?= $totalWebsite ?></strong></div>
      <div class="stat-pill"><span>Payment Reqs</span><strong><?= $totalRazor ?></strong></div>
    </div>
    <div class="sidebar-logout">
      <form method="POST">
        <button type="submit" name="admin_logout" class="nav-link" style="color:rgba(255,255,255,0.5);">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    </div>
  </aside>

  <!-- Main -->
  <main class="main-content">
    <div class="page-title">Requirements Submissions</div>
    <div class="page-subtitle">Manage and track all client requirement inquiries</div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-inbox"></i></div>
        <div><div class="stat-label">Total Submissions</div><div class="stat-value"><?= $totalAll ?></div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-bell"></i></div>
        <div><div class="stat-label">New / Unread</div><div class="stat-value"><?= $totalNew ?></div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-laptop-code"></i></div>
        <div><div class="stat-label">Website Requirements</div><div class="stat-value"><?= $totalWebsite ?></div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-credit-card"></i></div>
        <div><div class="stat-label">Payment & Shipping</div><div class="stat-value"><?= $totalRazor ?></div></div>
      </div>
    </div>

    <!-- Toolbar / Filters -->
    <form method="GET" action="admin.php">
      <div class="toolbar">
        <input type="text" name="q" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="🔍  Search by name, email, phone...">
        <select name="type">
          <option value="">All Types</option>
          <option value="Website Requirement" <?= $filterType === 'Website Requirement' ? 'selected' : '' ?>>Website Requirement</option>
          <option value="Razor Pay &amp; Shipping Requirement" <?= $filterType === 'Razor Pay & Shipping Requirement' ? 'selected' : '' ?>>Payment &amp; Shipping</option>
        </select>
        <select name="status">
          <option value="">All Statuses</option>
          <option value="New"         <?= $filterStatus === 'New' ? 'selected' : '' ?>>New</option>
          <option value="In Progress" <?= $filterStatus === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
          <option value="Completed"   <?= $filterStatus === 'Completed' ? 'selected' : '' ?>>Completed</option>
          <option value="On Hold"     <?= $filterStatus === 'On Hold' ? 'selected' : '' ?>>On Hold</option>
        </select>
        <button type="submit" class="btn-filter"><i class="fas fa-filter"></i> Filter</button>
        <a href="admin.php" class="btn-clear"><i class="fas fa-times"></i> Clear</a>
      </div>
    </form>

    <!-- Table -->
    <div class="table-card">
      <div class="table-header">
        <h3>Inquiries (<?= count($filtered) ?> results)</h3>
        <span>Showing <?= count($filtered) ?> of <?= $totalAll ?> total</span>
      </div>

      <?php if (empty($filtered)): ?>
      <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h3>No submissions found</h3>
        <p>No requirements have been submitted yet, or your filters returned no results.</p>
      </div>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Client</th>
            <th>Type</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($filtered as $idx => $entry): ?>
          <?php
            $id       = htmlspecialchars($entry['id'] ?? '');
            $fn       = htmlspecialchars($entry['fullName'] ?? ($entry['firstName'] ?? ''));
            $em       = htmlspecialchars($entry['email'] ?? '');
            $ph       = htmlspecialchars($entry['phone'] ?? '');
            $co       = htmlspecialchars($entry['company'] ?? '');
            $tp       = htmlspecialchars($entry['form_type'] ?? '');
            $st       = htmlspecialchars($entry['status'] ?? 'New');
            $dt       = htmlspecialchars($entry['created_at'] ?? '');
            $det      = htmlspecialchars($entry['details'] ?? '');
            $isWeb    = ($entry['form_type'] ?? '') === 'Website Requirement';
          ?>
          <tr id="entry-<?= $id ?>">
            <td style="color:var(--muted);font-size:13px;"><?= $totalAll - $idx ?></td>
            <td>
              <div class="td-name"><?= $fn ?></div>
              <div class="td-email"><?= $em ?></div>
              <?php if ($ph !== ''): ?><div class="td-email"><?= $ph ?></div><?php endif; ?>
              <?php if ($co !== ''): ?><div class="td-email" style="font-style:italic;"><?= $co ?></div><?php endif; ?>
            </td>
            <td class="td-type">
              <?php if ($isWeb): ?>
              <span class="type-badge-web"><i class="fas fa-laptop-code"></i> Website</span>
              <?php else: ?>
              <span class="type-badge-rzp"><i class="fas fa-credit-card"></i> Payment & Shipping</span>
              <?php endif; ?>
            </td>
            <td><?= statusBadge($st) ?></td>
            <td class="td-date"><?= $dt ?></td>
            <td>
              <button class="detail-btn" onclick="toggleDetail('detail-<?= $id ?>')">
                <i class="fas fa-chevron-down" id="icon-<?= $id ?>"></i> View Details
              </button>
            </td>
          </tr>
          <tr class="detail-row" id="detail-<?= $id ?>">
            <td colspan="6">
              <div class="detail-box">
                <pre><?= $det ?></pre>
                <div class="action-row">
                  <form method="POST" style="display:flex;gap:8px;align-items:center;">
                    <input type="hidden" name="entry_id" value="<?= $id ?>">
                    <select name="new_status" class="status-select">
                      <option value="New"         <?= $st === 'New' ? 'selected' : '' ?>>New</option>
                      <option value="In Progress" <?= $st === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                      <option value="Completed"   <?= $st === 'Completed' ? 'selected' : '' ?>>Completed</option>
                      <option value="On Hold"     <?= $st === 'On Hold' ? 'selected' : '' ?>>On Hold</option>
                    </select>
                    <button type="submit" name="update_status" class="btn-update"><i class="fas fa-save"></i> Update Status</button>
                  </form>
                  <form method="POST" onsubmit="return confirm('Are you sure you want to delete this submission?');">
                    <input type="hidden" name="entry_id" value="<?= $id ?>">
                    <button type="submit" name="delete_entry" class="btn-delete"><i class="fas fa-trash"></i> Delete</button>
                  </form>
                </div>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

  </main>
</div>

<script>
function toggleDetail(id) {
    const row = document.getElementById(id);
    const entryId = id.replace('detail-', '');
    const icon = document.getElementById('icon-' + entryId);
    if (row.style.display === 'table-row') {
        row.style.display = 'none';
        icon.className = 'fas fa-chevron-down';
    } else {
        row.style.display = 'table-row';
        icon.className = 'fas fa-chevron-up';
    }
}

// Auto-open if URL hash matches an entry
window.addEventListener('load', function() {
    const hash = window.location.hash;
    if (hash && hash.startsWith('#entry-')) {
        const entryId = hash.replace('#entry-', '');
        const detailRow = document.getElementById('detail-' + entryId);
        if (detailRow) {
            detailRow.style.display = 'table-row';
            const icon = document.getElementById('icon-' + entryId);
            if (icon) icon.className = 'fas fa-chevron-up';
            document.getElementById('entry-' + entryId)?.scrollIntoView({ behavior: 'smooth' });
        }
    }
});
</script>

<?php endif; ?>
</body>
</html>
