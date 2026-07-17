<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/captcha.php';
require_once __DIR__ . '/includes/db.php';
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
$verified = !empty($_SESSION['verified_phone']);
$draftJson = 'null';
if ($verified && isset($_SESSION['user_id'])) {
    try {
        $db = pdm_get_db();
        $draftStmt = $db->prepare('SELECT form_data FROM draft_requirements WHERE user_id = ? ORDER BY id DESC LIMIT 1');
        $draftStmt->execute([$_SESSION['user_id']]);
        $draftRecord = $draftStmt->fetch();
        if ($draftRecord) {
            $draftJson = $draftRecord['form_data'];
        }
    } catch (Exception $dbEx) {
        if (pdm_is_local()) {
            $draftFile = __DIR__ . '/data/draft_requirements.json';
            if (file_exists($draftFile)) {
                $drafts = json_decode(file_get_contents($draftFile), true) ?: [];
                if (isset($drafts[$_SESSION['user_id']])) {
                    $draftJson = json_encode($drafts[$_SESSION['user_id']]['form_data']);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-IN" lang="en-IN">

<head>
  <title>Requirements Form - PerformDigi Monetize</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="sass/main.css">
  <link rel='stylesheet' href='assets/css/owl.carousel.css'>
  <link rel='stylesheet' href='assets/css/owl.theme.default.css'>
  <link rel="stylesheet" href="assets/css/aos.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="fonts/font-awesome.min.css" />
  <link rel="icon" type="image/x-icon" href="images/fav.jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    /* ===== BASE ===== */
    body {
        
        background: linear-gradient(135deg, #f5f8fc 0%, #fdf9f5 50%, #f5f7fc 100%);
        min-height: 100vh;
    }

    /* ===== SECTION BACKGROUND OVERRIDE ===== */
    html body .digital-foot-printsec.are-you-looking,
    .digital-foot-printsec.are-you-looking {
        background: linear-gradient(135deg, #f5f8fc 0%, #fdf9f5 50%, #f5f7fc 100%) !important;
        min-height: 100vh;
        padding: 60px 0;
    }

    /* ===== FORM CONTAINER ===== */
    .kjhdsf, .kigdfkjh {
        width: 100%;
        padding: 14px 20px;
        border: 2px solid #053c7d !important;
        border-radius: 30px;
        height: 50px;
        font-size: 16px;
        background: #fff;
        color: #333;
        transition: all 0.3s ease;
        outline: none;
    }
    .kjhdsf:focus, .kigdfkjh:focus {
        border-color: #ff8500 !important;
        box-shadow: 0 0 0 4px rgba(255,133,0,0.10);
    }
    .kjhdsf:hover, .kigdfkjh:hover {
        border-color: #b0b7c3;
    }
    
    /* ===== CUSTOM FILE UPLOAD ===== */
    .custom-file-upload-wrapper {
        position: relative;
        width: 100%;
    }
    .custom-file-upload-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0 8px 0 20px;
        border: 2px solid #053c7d !important;
        border-radius: 30px;
        height: 50px;
        font-size: 15px;
        background: #fff;
        color: #333;
        transition: all 0.3s ease;
        cursor: pointer;
        user-select: none;
    }
    .custom-file-upload-box:hover {
        border-color: #b0b7c3;
    }
    .custom-file-upload-box:focus-within {
        border-color: #ff8500 !important;
        box-shadow: 0 0 0 4px rgba(255,133,0,0.10);
    }
    .upload-placeholder-text {
        color: #777;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-right: 15px;
        font-weight: 500;
    }
    .upload-placeholder-text.has-file {
        color: #333;
        font-weight: 600;
    }
    .upload-btn {
        background: #053c7d;
        color: #fff;
        border: none;
        border-radius: 20px;
        padding: 6px 18px;
        font-size: 13px;
        font-weight: 600;
        height: 34px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    .upload-btn:hover {
        background: #ff8500;
        color: #fff;
    }

    .oiuwqer {
        width: 100%;
        border: 2px solid #053c7d !important;
        border-radius: 15px;
        resize: vertical;
        padding: 15px 20px;
        font-size: 16px;
        outline: none;
        transition: all 0.3s ease;
    }
    .oiuwqer:focus {
        border-color: #ff8500 !important;
        box-shadow: 0 0 0 4px rgba(255,133,0,0.10);
    }
    .oiuwqer:hover {
        border-color: #b0b7c3;
    }
    .zmxncvo {
        font-size: 1.05rem;
        font-weight: 600;
        color: #053c7d;
        margin-bottom: 10px;
        margin-top: 12px;
        display: block;
    }
    .custom-form-container {
        width: 100%;
        max-width: 1320px;
        padding: 50px 48px;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 8px 40px rgba(5,60,125,0.10), 0 1px 4px rgba(0,0,0,0.06);
        border-top: 4px solid #ff8500;
        margin: 40px auto;
        color: #333;
        position: relative;
        overflow: hidden;
    }
    .digital-foot-printsec.are-you-looking:before {
        background: none !important;
        display: none !important;
    }
    .form-wrapper {
        display: flex;
        justify-content: center;
        width: 100%;
    }

    /* ===== STEP PROGRESS BAR ===== */
    .wizard-progress-wrap {
        margin-bottom: 40px;
    }
    .wizard-steps-track {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0;
        position: relative;
        margin-bottom: 12px;
    }
    .wizard-step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
    }
    .wizard-step-circle {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #e8eaf6;
        color: #9e9e9e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 17px;
        border: 3px solid #e8eaf6;
        transition: all 0.4s cubic-bezier(.4,0,.2,1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    }
    .wizard-step-circle.is-active {
        background: #ff8500;
        color: #fff;
        border-color: #ff8500;
        box-shadow: 0 0 0 6px rgba(255,133,0,0.18), 0 4px 16px rgba(255,133,0,0.35);
        transform: scale(1.12);
    }
    .wizard-step-circle.is-done {
        background: #053c7d;
        color: #fff;
        border-color: #053c7d;
    }
    .wizard-step-circle.is-done::after {
        content: "\2713";
        font-size: 18px;
    }
    .wizard-step-circle.is-done span { display: none; }
    .wizard-step-label {
        font-size: 11.5px;
        font-weight: 600;
        margin-top: 8px;
        color: #aaa;
        white-space: nowrap;
        letter-spacing: 0.02em;
        text-align: center;
    }
    @media (max-width: 500px) {
        .wizard-step-label {
            white-space: normal;
            max-width: 60px;
            line-height: 1.3;
        }
    }
    .wizard-step-item.is-active .wizard-step-label { color: #ff8500; }
    .wizard-step-item.is-done  .wizard-step-label { color: #053c7d; }

    .wizard-connector {
        flex: 1;
        height: 4px;
        background: #e8eaf6;
        border-radius: 2px;
        margin: 0 4px;
        margin-bottom: 30px;
        min-width: 40px;
        max-width: 120px;
        transition: background 0.4s ease;
        position: relative;
        z-index: 1;
    }
    .wizard-connector.filled { background: #053c7d; }

    /* ===== STEP PANELS ===== */
    .form-step-panel {
        display: none;
        animation: stepFadeIn 0.35s ease-out;
    }
    .form-step-panel.active { display: block; }
    @keyframes stepFadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    /* ===== OPTION CARDS ===== */
    .option-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 14px;
        margin-bottom: 12px;
    }
    .option-card {
        border: 2px solid #053c7d !important;
        border-radius: 12px;
        padding: 18px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fafafa;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .option-card i {
        font-size: 22px;
        color: #053c7d;
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }
    .option-card span {
        font-size: 14px;
        font-weight: 600;
        color: #444;
    }
    .option-card input[type="radio"],
    .option-card input[type="checkbox"] { display: none; }
    .option-card.selected {
        border-color: #ff8500;
        background: rgba(255,133,0,0.05);
    }
    .option-card.selected i { color: #ff8500; transform: scale(1.1); }
    .option-card.selected::after {
        content: "\f00c";
        
        font-weight: 900;
        position: absolute;
        top: 9px; right: 10px;
        color: #ff8500;
        font-size: 13px;
    }

    /* ===== STANDARD LEGAL CARD ===== */
    .std-legal-card:hover {
        border-color: #ff8500 !important;
        background: rgba(255,133,0,0.03) !important;
    }
    .std-legal-card.slc-selected {
        border-color: #ff8500 !important;
        background: rgba(255,133,0,0.06) !important;
        box-shadow: 0 4px 14px rgba(255,133,0,0.10);
    }
    .std-legal-card.slc-selected .slc-box {
        background: #ff8500 !important;
        border-color: #ff8500 !important;
    }
    .std-legal-card.slc-selected .slc-box .fa-check {
        display: inline-block !important;
    }

    /* ===== HERO SELECTOR CARDS ===== */
    .form-type-hero {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) { .form-type-hero { grid-template-columns: 1fr; } }
    .hero-selector-card {
        border: 2px solid #eee;
        border-radius: 16px;
        padding: 28px 18px;
        text-align: center;
        cursor: pointer;
        background: #fff;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .hero-selector-card i { font-size: 38px; color: #053c7d; margin-bottom: 12px; }
    .hero-selector-card h5 { font-size: 17px; font-weight: 700; color: #212529; margin-bottom: 8px; }
    .hero-selector-card p { font-size: 13px; color: #777; margin-bottom: 0; }
    .hero-selector-card.selected {
        border-color: #ff8500;
        background: rgba(255,133,0,0.04);
        box-shadow: 0 8px 22px rgba(255,133,0,0.12);
    }
    .hero-selector-card.selected i { color: #ff8500; }

    /* ===== NAV BUTTONS ===== */
    .wizard-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 38px;
        border-top: 2px solid #f5f5f5;
        padding-top: 24px;
    }
    .btn-nav-prev {
        background: #f3f4f6;
        color: #555;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 13px 32px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 15px;
        transition: all 0.22s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
    }
    .btn-nav-prev:hover { background: #e5e7eb; }
    .btn-nav-next {
        background: linear-gradient(90deg, #ff8500, #ffaa00);
        color: #fff;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 13px 38px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 15px;
        transition: all 0.22s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(255,133,0,0.3);
        white-space: nowrap;
    }
    .btn-nav-next:hover { box-shadow: 0 6px 22px rgba(255,133,0,0.45); transform: translateY(-1px); }
    .btn-nav-submit {
        background: linear-gradient(90deg, #053c7d, #0e5db8);
        color: #fff;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 13px 40px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 15px;
        transition: all 0.22s;
        box-shadow: 0 4px 15px rgba(5,60,125,0.3);
        white-space: nowrap;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-nav-submit:hover { box-shadow: 0 6px 22px rgba(5,60,125,0.45); transform: translateY(-1px); }
    .btn-nav-submit:disabled { background: #ccc; cursor: not-allowed; box-shadow: none; transform: none; }

    /* ===== STEP HEADER ===== */
    .step-section-title {
        font-size: 22px;
        font-weight: 800;
        color: #053c7d;
        margin-bottom: 6px;
    }
    .step-section-sub {
        font-size: 14px;
        color: #888;
        margin-bottom: 28px;
    }

    @media (max-width: 600px) {
        .custom-form-container { padding: 30px 18px; }
        .wizard-connector { min-width: 20px; }
    }

    /* Full-width company field */
    .company-full-row { margin-bottom: 0; }
    .company-full-row input { width: 100%; }

    @media (max-width: 768px) {
        .product-details-grid {
            grid-template-columns: 1fr !important;
        }
    }

    /* ===== COMPACT SPACING ===== */
    .mb-4 { margin-bottom: 18px !important; }
    .mb-3 { margin-bottom: 10px !important; }
    .mb-2 { margin-bottom: 7px !important; }
    .custom-form-container { padding: 36px 38px; }
    .step-section-title { margin-bottom: 4px; font-size: 20px; }
    .step-section-sub { margin-bottom: 20px; }
    .wizard-progress-wrap { margin-bottom: 28px; }
    .wizard-nav { margin-top: 26px; padding-top: 18px; }

    /* ===== WEBSITE SUB-CHOICE (inside Step 3) ===== */
    .web-situation-block {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 20px;
    }
    @media (max-width: 600px) { .web-situation-block { grid-template-columns: 1fr; } }
    .web-sit-card {
        border: 2px solid #eee;
        border-radius: 14px;
        padding: 16px 14px;
        text-align: center;
        cursor: pointer;
        background: #fff;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        position: relative;
    }
    .web-sit-card i { font-size: 24px; color: #053c7d; transition: all 0.3s; }
    .web-sit-card .sit-title { font-size: 14px; font-weight: 700; color: #212529; }
    .web-sit-card .sit-desc { font-size: 11.5px; color: #888; line-height: 1.45; }
    .web-sit-card.selected {
        border-color: #ff8500;
        background: rgba(255,133,0,0.04);
        box-shadow: 0 5px 16px rgba(255,133,0,0.12);
    }
    .web-sit-card.selected i { color: #ff8500; transform: scale(1.08); }
    .web-sit-card.selected::after {
        content: "\f00c";
        
        font-weight: 900;
        position: absolute;
        top: 9px; right: 11px;
        color: #ff8500;
        font-size: 12px;
    }
    .section-divider {
        border: none;
        border-top: 2px dashed #e8eaf6;
        margin: 18px 0;
    }

    /* ===== PILL AND CARD STYLING FOR POLICIES ===== */
    .pill-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 6px;
        margin-bottom: 8px;
    }
    .pill-item {
        background: #f3f4f6;
        color: #4b5563;
        border: 1px solid #e5e7eb;
        padding: 7px 15px;
        border-radius: 20px;
        font-size: 13.5px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }
    .pill-item:hover {
        background: #e5e7eb;
        color: #1f2937;
    }
    .pill-item.selected {
        background: rgba(255, 133, 0, 0.08);
        color: #ff8500;
        border-color: #ff8500;
        font-weight: 600;
    }
    .charge-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 10px;
        margin-top: 6px;
        margin-bottom: 8px;
    }
    .charge-card-grid.spec-three-cols {
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    }
    @media(max-width: 600px) {
        .charge-card-grid, .charge-card-grid.spec-three-cols {
            grid-template-columns: repeat(2, 1fr) !important;
        }
    }
    .charge-card {
        background: #fafafa;
        border: 1.5px solid #053c7d;
        border-radius: 10px;
        padding: 12px 16px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: left;
    }
    .charge-card:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }
    .charge-card.selected {
        background: rgba(255, 133, 0, 0.08);
        border-color: #ff8500;
    }
    .charge-card .cc-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 2px;
    }
    .charge-card.selected .cc-title {
        color: #ff8500;
    }
    .charge-card .cc-desc {
        font-size: 11.5px;
        color: #6b7280;
    }
    .pdm-switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 25px;
        flex-shrink: 0;
    }
    .pdm-switch input { 
        opacity: 0;
        width: 0;
        height: 0;
    }
    .pdm-slider {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #ccc;
        -webkit-transition: .3s;
        transition: .3s;
        border-radius: 24px;
    }
    .pdm-slider:before {
        position: absolute;
        content: "";
        height: 19px;
        width: 19px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        -webkit-transition: .3s;
        transition: .3s;
        border-radius: 50%;
    }
    .pdm-switch input:checked + .pdm-slider {
        background-color: #ff8500;
    }
    .pdm-switch input:checked + .pdm-slider:before {
        -webkit-transform: translateX(21px);
        -ms-transform: translateX(21px);
        transform: translateX(21px);
    }

    /* ===== MOBILE RESPONSIVE POLICY GRID & ALIGNMENT ===== */
    @media (max-width: 768px) {
        .mobile-pill-grid-layout {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 10px !important;
            width: 100% !important;
        }
        .mobile-pill-grid-layout .pill-item {
            width: 100% !important;
            text-align: center !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 40px !important;
            padding: 0 10px !important;
        }
        .mobile-pill-grid-layout.has-seven-items .pill-item:nth-child(7) {
            grid-column: span 2 !important;
        }
        .mobile-pill-grid-layout.has-odd-items .pill-item:last-of-type {
            grid-column: span 2 !important;
        }
        .policy-card-header {
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
            text-align: center !important;
            gap: 12px !important;
        }
        .policy-card-header h4 {
            justify-content: center !important;
        }
        .delivery-time-row {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 6px !important;
        }
        .delivery-time-row > span:first-child {
            width: 100% !important;
            display: block !important;
            margin-bottom: 4px !important;
        }
    }

    /* ===== OTP MODAL STYLES ===== */
    .otp-modal {
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }
    .otp-modal-content {
        background-color: #fff;
        padding: 30px 40px;
        border-radius: 16px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        position: relative;
        text-align: center;
        animation: modalScaleIn 0.3s ease;
    }
    @keyframes modalScaleIn {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    .otp-close {
        position: absolute;
        right: 20px;
        top: 15px;
        font-size: 28px;
        font-weight: bold;
        color: #aaa;
        cursor: pointer;
        transition: color 0.2s;
    }
    .otp-close:hover {
        color: #333;
    }
    .btn-save-draft {
        background: #ffffff;
        color: #053c7d;
        border: 2px solid #053c7d;
        outline: none;
        cursor: pointer;
        padding: 11px 25px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 15px;
        transition: all 0.22s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        white-space: nowrap;
    }
    .btn-save-draft:hover {
        background: rgba(5,60,125,0.05);
        border-color: #ff8500;
        color: #ff8500;
    }
  </style>
  <?php if (pdm_recaptcha_enabled()): ?>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
            font-family: 'Inter', sans-serif !important;
        }
    </style>
</head>

<body>
  <!-- OTP Verification Modal -->
  <div id="otpModal" class="otp-modal" style="display: none;">
    <div class="otp-modal-content">
      <span class="otp-close" onclick="closeOtpModal()">&times;</span>
      <h3 style="color: #053c7d; font-weight: 800; margin-bottom: 15px;"><i class="fas fa-key" style="color: #ff8500;"></i> Phone Verification</h3>
      <p style="font-size: 14px; margin-bottom: 20px; line-height: 1.5;">We've sent a 6-digit OTP code to <strong id="otpEmailSpan" style="color: #053c7d;"></strong> to verify your phone number <strong id="otpPhoneSpan" style="color: #053c7d;"></strong>.</p>
      <div class="mb-4">
        <input type="text" id="otp_code_input" class="kigdfkjh text-center" maxlength="6" placeholder="Enter OTP" style="font-size: 22px; letter-spacing: 6px; height: 55px; font-weight: bold; border-radius: 12px; border: 2px solid #ff8500; width: 80%;">
      </div>
      <div style="display: flex; gap: 10px; justify-content: center;">
        <button type="button" class="btn-nav-prev" style="padding: 10px 25px;" onclick="closeOtpModal()">Cancel</button>
        <button type="button" class="btn-nav-submit" id="btnVerifyOtp" style="padding: 10px 25px;" onclick="submitOtpVerification()">Verify & Create Account</button>
      </div>
      <div class="mt-4" style="font-size: 13px;">
        Didn't receive the email? <a href="javascript:void(0)" onclick="resendOtp()" style="color: #ff8500; font-weight: 700; text-decoration: none;">Resend OTP</a>
      </div>
    </div>
  </div>
  
  <?php include 'top-header.php'; ?>

  <div id="smooth-wrapper">
    <div id="smooth-content">

      <section class="banner-sec seo-header common-banner-sec">
        <?php include 'header.php'; ?>
      </section>

      <div class="digital-foot-printsec are-you-looking" data-aos="fade-in" style="background: linear-gradient(135deg, #f5f8fc 0%, #fcf8f5 100%) !important;">
        <div class="svglines orange-line" data-aos="fade">
            <svg xmlns="http://www.w3.org/2000/svg" width="650.317" height="634.22" viewBox="0 0 830.317 634.22" pathLength="200">
                <path id="Path_34310" data-name="Path 34310" d="M0,0C52.91,20.556,138.137,51.873,185.884,96.287,259.015,164.312,422.8,244.354,533.069,235.8s125.43-44.13,177.967-47.268c55.731-3.327,86.33,2.012,97.286-1.88" transform="translate(822.094 209.721) rotate(149)" fill="none" stroke="#f90" stroke-linecap="round" stroke-width="9.261" />
            </svg>
        </div>
        <div class="svglines blue-line" data-aos="fade">
            <svg xmlns="http://www.w3.org/2000/svg" width="915.635" height="666.869" viewBox="0 0 915.635 666.869">
                <path id="Path_34311" data-name="Path 34311" d="M0,0C44.484,36.171,186.095,41.743,250.233,32.011,532.333-10.8,592.912,295.216,927.662,172.747" transform="translate(906.648 180.397) rotate(149)" fill="none" stroke="#005fff" stroke-linecap="round" stroke-width="9.312" />
            </svg>
        </div>


        <div class="container" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="1500">
          <div class="row justify-content-center">
            
            <div class="form-wrapper" id="formContainer">

              <div class="custom-form-container">
                <h2 class="text-center mb-1" style="color: #053c7d; font-weight: 800; font-size: 30px;">Project Requirements</h2>
                <p class="text-center text-muted mb-4" style="font-size: 14px;">Complete each step below — our team will get back to you shortly.</p>

                 <!-- ===== STEP PROGRESS ===== -->
                 <div class="wizard-progress-wrap">
                   <div class="wizard-steps-track">
                     <div class="wizard-step-item is-active" id="wizItem1">
                       <div class="wizard-step-circle is-active" id="wizCircle1"><span>1</span></div>
                       <div class="wizard-step-label">Contact Info</div>
                     </div>
                     <div class="wizard-connector" id="wizConn1"></div>
                     <div class="wizard-step-item" id="wizItem2">
                       <div class="wizard-step-circle" id="wizCircle2"><span>2</span></div>
                       <div class="wizard-step-label">Requirement</div>
                     </div>
                     <div class="wizard-connector" id="wizConn2"></div>
                     <div class="wizard-step-item" id="wizItem3">
                       <div class="wizard-step-circle" id="wizCircle3"><span>3</span></div>
                       <div class="wizard-step-label">Specifications</div>
                     </div>
                     <div class="wizard-connector" id="wizConn3"></div>
                     <div class="wizard-step-item" id="wizItem4">
                       <div class="wizard-step-circle" id="wizCircle4"><span>4</span></div>
                       <div class="wizard-step-label">Submit</div>
                     </div>
                   </div>
                 </div>

                <form id="requirementsForm" method="post">
                   <input type="hidden" name="form_type" id="form_type" value="">

                   <!-- ===== STEP 1 : Contact Information ===== -->
                   <div class="form-step-panel active" id="step1">
                     <div class="step-section-title">&#128100; Contact Information</div>
                     <div class="step-section-sub">Tell us who you are so we can reach you.</div>

                     <div class="woeiur">
                       <div>
                         <label class="zmxncvo">First Name <span class="text-danger">*</span></label>
                         <input id="req_firstName" name="firstName" type="text" class="kjhdsf mb-3" placeholder="First Name" value="<?= htmlspecialchars($_SESSION['user_first_name'] ?? '') ?>">
                       </div>
                       <div>
                         <label class="zmxncvo">Last Name</label>
                         <input id="req_lastName" name="lastName" type="text" class="kjhdsf mb-3" placeholder="Last Name" value="<?= htmlspecialchars($_SESSION['user_last_name'] ?? '') ?>">
                       </div>
                     </div>
                     <div class="woeiur">
                       <div>
                         <label class="zmxncvo">Email Address <span class="text-danger">*</span></label>
                         <input id="req_email" name="email" type="email" class="kigdfkjh mb-3" placeholder="Email Address" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>">
                       </div>
                       <div>
                         <label class="zmxncvo">Phone Number <span class="text-danger">*</span></label>
                         <input id="req_phone" name="phone" type="tel" class="kigdfkjh mb-3" placeholder="Phone Number" value="<?= htmlspecialchars($_SESSION['user_phone'] ?? '') ?>">
                       </div>
                     </div>
                     <!-- Company / Brand Name — full width -->
                     <div class="company-full-row">
                       <label class="zmxncvo">Company / Brand Name</label>
                       <input id="req_company" name="company" type="text" class="kjhdsf mb-3" placeholder="Company or Brand Name (optional)">
                     </div>

                     <div class="wizard-nav">
                       <span></span>
                       <button type="button" class="btn-nav-next" onclick="wizardNext(1)">Next &rarr;</button>
                     </div>
                   </div>

                  <!-- ===== STEP 2 : Requirement Type ===== -->
                  <div class="form-step-panel" id="step2">
                    <div class="step-section-title">&#128203; Website Type</div>
                    <div class="step-section-sub">are you looking for service website or e-commerce website?</div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 35px;" class="desktop-2col">
                      <div class="hero-selector-card" id="heroWebsite" onclick="toggleFormTypeSelection('website')">
                        <i class="fas fa-laptop-code"></i>
                        <h5>Website Requirement</h5>
                        <p>Redesign or build a new corporate website.</p>
                      </div>
                      <div class="hero-selector-card" id="heroEcommerce" onclick="toggleFormTypeSelection('ecommerce')">
                        <i class="fas fa-shopping-cart"></i>
                        <h5>E-Commerce Requirement</h5>
                        <p>Build an online store with product catalog.</p>
                      </div>
                    </div>

                    <div class="wizard-nav">
                       <button type="button" class="btn-nav-prev" onclick="wizardBack(2)">&larr; Back</button>
                       <button type="button" class="btn-save-draft pdm-draft-btn" style="display: none;" onclick="saveDraft()"><i class="fas fa-save"></i> Save Draft</button>
                       <button type="button" class="btn-nav-next" onclick="wizardNext(2)">Next &rarr;</button>
                     </div>
                  </div>

                  <!-- ===== STEP 3 : Specifications + Submit ===== -->
                  <!-- ===== STEP 3 : Core Specifications ===== -->
                  <div class="form-step-panel" id="step3">

                    <!-- ===== WEBSITE REQUIREMENT FLOW (STEP 3) ===== -->
                    <div id="sectionWebsiteFieldsStep3" style="display: none;">
                      <div class="step-section-title"><i class="fas fa-laptop-code" style="color: #053c7d; margin-right: 8px;"></i> Website Core Setup</div>
                      <div class="step-section-sub">Tell us about your website situation and logo requirements.</div>

                      <!-- Website sub-choice -->
                      <label class="zmxncvo">1. What is your website situation? *</label>
                      <div class="web-situation-block">
                        <div class="web-sit-card" id="sitHaveWebsite" onclick="selectWebsiteSub('have')">
                          <i class="fas fa-globe"></i>
                          <div class="sit-title">I already have a website</div>
                          <div class="sit-desc">Update, redesign, or add features to my existing site.</div>
                        </div>
                        <div class="web-sit-card" id="sitNewWebsite" onclick="selectWebsiteSub('new')">
                          <i class="fas fa-plus-circle"></i>
                          <div class="sit-title">I need a new website</div>
                          <div class="sit-desc">Build a brand-new website from scratch.</div>
                        </div>
                      </div>

                      <!-- Website URL Input (only visible when "I already have a website" is selected) -->
                      <div id="websiteUrlContainer" class="mt-3 mb-3" style="display: none;">
                        <div class="mb-4">
                          <label class="zmxncvo" style="font-size: 0.95rem; margin-bottom: 6px;">2. Your Existing Website URL <span class="text-danger">*</span></label>
                          <input type="url" name="web_existing_url" id="web_existing_url" class="kigdfkjh" placeholder="e.g. https://www.yourwebsite.com">
                        </div>
                        <div>
                          <label class="zmxncvo" style="font-size: 0.95rem; margin-bottom: 6px;">Enter your Services</label>
                          <input type="text" name="web_existing_services_link" id="web_existing_services_link" class="kigdfkjh mb-2" placeholder="paste a link here">
                          <label style="font-size: 0.85rem; color: #555; font-weight: 600; margin-bottom: 6px; display: block;"><i class="fas fa-upload" style="color: #053c7d; margin-right: 5px;"></i> add your file</label>
                          <div class="custom-file-upload-wrapper">
                            <input type="file" name="web_existing_services_file" id="web_existing_services_file" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf,.png,.jpg,.jpeg" onchange="updateFileName(this, 'web_existing_services_text')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_existing_services_file').click()">
                              <span id="web_existing_services_text" class="upload-placeholder-text">add your file</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> upload a file</button>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Website Type Dropdown (only visible when "I need a new website" is selected) -->
                      <div id="newWebsiteTypeContainer" class="mt-3 mb-3" style="display: none;">
                        <label class="zmxncvo" style="font-size: 0.95rem; margin-bottom: 6px;">2. What type of website do you need? <span class="text-danger">*</span></label>
                        <select name="web_new_type" id="web_new_type" class="kigdfkjh" onchange="toggleOtherWebsiteType(this.value)">
                          <option value="">Select an option</option>
                          <option value="Business Website">Business Website</option>
                          <option value="Travel Website">Travel Website</option>
                          <option value="Healthcare Website">Healthcare Website</option>
                          <option value="Real Estate Website">Real Estate Website</option>
                          <option value="Educational Website">Educational Website</option>
                          <option value="Portfolio Website">Portfolio Website</option>
                          <option value="Blog/News Website">Blog/News Website</option>
                          <option value="Landing Page">Landing Page</option>
                          <option value="Other">Other (Specify)</option>
                        </select>
                        <div id="otherWebsiteTypeContainer" class="mt-2" style="display: none;">
                          <input type="text" name="web_new_type_other" id="web_new_type_other" class="kigdfkjh" placeholder="Please specify">
                        </div>
                        
                        <div class="mt-3 mb-3">
                          <label class="zmxncvo" style="font-size: 0.95rem; margin-bottom: 6px;">3. What is the purpose of the website? <span class="text-danger">*</span></label>
                          <div id="web_new_purpose" style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px; padding: 15px; border: 2px solid #e8eaf6; border-radius: 12px; background: #fafafa;">
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 10px; margin-bottom: 0; font-size: 15px; font-weight: 500; color: #333;">
                              <input type="checkbox" name="web_new_purpose[]" value="Generate Leads" style="width: 18px; height: 18px; cursor: pointer;"> Generate Leads
                            </label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 10px; margin-bottom: 0; font-size: 15px; font-weight: 500; color: #333;">
                              <input type="checkbox" name="web_new_purpose[]" value="Book Appointments" style="width: 18px; height: 18px; cursor: pointer;"> Book Appointments
                            </label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 10px; margin-bottom: 0; font-size: 15px; font-weight: 500; color: #333;">
                              <input type="checkbox" name="web_new_purpose[]" value="Showcase Services" style="width: 18px; height: 18px; cursor: pointer;"> Showcase Services
                            </label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 10px; margin-bottom: 0; font-size: 15px; font-weight: 500; color: #333;">
                              <input type="checkbox" name="web_new_purpose[]" value="Build Brand Awareness" style="width: 18px; height: 18px; cursor: pointer;"> Build Brand Awareness
                            </label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 10px; margin-bottom: 0; font-size: 15px; font-weight: 500; color: #333;">
                              <input type="checkbox" name="web_new_purpose[]" value="Provide Information" style="width: 18px; height: 18px; cursor: pointer;"> Provide Information
                            </label>
                            <label style="cursor: pointer; display: flex; align-items: center; gap: 10px; margin-bottom: 0; font-size: 15px; font-weight: 500; color: #333;">
                              <input type="checkbox" name="web_new_purpose[]" value="Other" style="width: 18px; height: 18px; cursor: pointer;"> Other
                            </label>
                          </div>
                        </div>
                        
                        <div class="mt-3 mb-3">
                          <label class="zmxncvo" style="font-size: 0.95rem; margin-bottom: 6px;">4. How many pages do you need? <span class="text-danger">*</span></label>
                          <select name="web_new_pages" id="web_new_pages" class="kigdfkjh">
                            <option value="">Select an option</option>
                            <option value="1 Page (Landing Page)">1 Page (Landing Page)</option>
                            <option value="5-10 Pages">5–10 Pages</option>
                            <option value="10-20 Pages">10–20 Pages</option>
                            <option value="20+ Pages">20+ Pages</option>
                            <option value="Not Sure">Not Sure</option>
                          </select>
                        </div>
                      </div>

                      <hr class="section-divider">

                      <div class="mb-4">
                        <label class="zmxncvo" id="logo_req_label">2. Logo Requirement *</label>
                        <div class="option-card-grid">
                          <label class="option-card">
                            <input type="radio" name="web_logo" value="I have a logo" onchange="handleOptionCardChange(this); toggleLogoUpload(this.value)">
                            <i class="fas fa-upload"></i>
                            <span>I have a logo</span>
                          </label>
                          <label class="option-card">
                            <input type="radio" name="web_logo" value="I need logo designing" onchange="handleOptionCardChange(this); toggleLogoUpload(this.value)">
                            <i class="fas fa-paint-brush"></i>
                            <span>I need logo designing</span>
                          </label>
                        </div>
                        <div id="logoUploadContainer" class="mt-2" style="display: none;">
                          <label style="font-size: 0.85rem; color: #555; font-weight: 600; margin-bottom: 6px; display: block;"><i class="fas fa-upload" style="color: #053c7d; margin-right: 5px;"></i> Upload a file or photo of your logo</label>
                          <div class="custom-file-upload-wrapper">
                            <input type="file" name="web_logo_file" id="web_logo_file" style="display: none;" accept="image/*" onchange="updateFileName(this, 'web_logo_text')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_logo_file').click()">
                              <span id="web_logo_text" class="upload-placeholder-text">Upload a file or photo of your logo</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>
                        </div>
                        <div id="logoDesignOptionsContainer" class="mt-3" style="display: none;">
                          <div class="row">
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Logo Type <span class="text-danger">*</span></label>
                              <select name="logo_type" class="kigdfkjh">
                                <option value="">Select an option</option>
                                <option value="Text Logo">Text Logo</option>
                                <option value="Icon + Text">Icon + Text</option>
                                <option value="Symbol">Symbol</option>
                                <option value="Not Sure">Not Sure</option>
                              </select>
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Preferred Style <span class="text-danger">*</span></label>
                              <select name="logo_style" class="kigdfkjh">
                                <option value="">Select an option</option>
                                <option value="Modern">Modern</option>
                                <option value="Minimalist">Minimalist</option>
                                <option value="Luxury">Luxury</option>
                                <option value="Corporate">Corporate</option>
                                <option value="Creative">Creative</option>
                                <option value="Other">Other</option>
                              </select>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Preferred Colors <span class="text-muted" style="font-weight:normal; font-size:0.85rem;">(Optional)</span></label>
                              <input type="text" name="logo_colors" class="kigdfkjh" placeholder="Any preferred colors for the logo?">
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Inspiration <span class="text-danger">*</span></label>
                              <input type="text" name="logo_inspiration" class="kigdfkjh" placeholder="Share links to logos or brands you like">
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12 mb-3">
                              <label class="zmxncvo">Logo Usage</label>
                              <select name="logo_usage" class="kigdfkjh">
                                <option value="">Where will the logo be used?</option>
                                <option value="Website">Website</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Print">Print</option>
                                <option value="Packaging">Packaging</option>
                                <option value="Multiple/All of the above">Multiple / All of the above</option>
                                <option value="Other">Other</option>
                              </select>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12 mb-3">
                              <label class="zmxncvo">Additional Requirements <span class="text-muted" style="font-weight:normal; font-size:0.85rem;">(Optional)</span></label>
                              <textarea name="logo_additional_requirements" class="oiuwqer" rows="2" placeholder="Any specific ideas, symbols, or requirements?"></textarea>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="mb-4">
                        <label class="zmxncvo" style="font-size: 0.95rem; margin-bottom: 6px;">3. Enter your Services</label>
                        <input type="text" name="web_logo_services_link" id="web_logo_services_link" class="kigdfkjh mb-2" placeholder="paste a link here">
                        <div class="custom-file-upload-wrapper mt-2">
                          <input type="file" name="web_logo_services_file" id="web_logo_services_file" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf,.png,.jpg,.jpeg" onchange="updateFileName(this, 'web_logo_services_text')">
                          <div class="custom-file-upload-box" onclick="document.getElementById('web_logo_services_file').click()">
                            <span id="web_logo_services_text" class="upload-placeholder-text">upload your file</span>
                            <button type="button" class="upload-btn"><i class="fas fa-upload"></i> upload a file</button>
                          </div>
                        </div>
                      </div>

                      <div class="mb-4">
                        <label class="zmxncvo" id="content_req_label">4. Brief your business</label>
                        <div id="webContentCommentWrapper" style="display: block;">
                          <textarea name="web_content_comment" class="oiuwqer mt-2" rows="2" placeholder="Just Give a brief to us we will manage"></textarea>
                        </div>
                      </div>
                    </div>

                    <!-- ===== E-COMMERCE SETUP FLOW (STEP 3) ===== -->
                    <div id="sectionRazorpayFieldsStep3" style="display: none;">
                      <div class="step-section-title"><i class="fas fa-shopping-cart" style="color: #053c7d; margin-right: 8px;"></i> E-Commerce Core Setup</div>
                      <div class="step-section-sub">Configure your store's content, logo preference, shipping, and return policies.</div>

                      <!-- 1. Content Setup Pages -->
                      <div class="mb-4">
                        <label class="zmxncvo">1. Brief your business</label>
                        <div id="ecoContentCommentWrapper" style="display: block;">
                          <textarea name="eco_content_comment" class="oiuwqer mt-2" rows="2" placeholder="Just Give a brief to us we will manage"></textarea>
                        </div>
                      </div>

                      <!-- 2. Logo Requirement -->
                      <div class="mb-4">
                        <label class="zmxncvo">2. Logo Requirement *</label>
                        <div class="option-card-grid">
                          <label class="option-card">
                            <input type="radio" name="eco_logo" value="I have a logo" onchange="handleOptionCardChange(this); toggleEcoLogoUpload(this.value)">
                            <i class="fas fa-upload"></i>
                            <span>I have a logo</span>
                          </label>
                          <label class="option-card">
                            <input type="radio" name="eco_logo" value="I need logo designing" onchange="handleOptionCardChange(this); toggleEcoLogoUpload(this.value)">
                            <i class="fas fa-paint-brush"></i>
                            <span>I need logo designing</span>
                          </label>
                        </div>
                        <div id="ecoLogoUploadContainer" class="mt-2" style="display: none;">
                          <label style="font-size: 0.85rem; color: #555; font-weight: 600; margin-bottom: 6px; display: block;"><i class="fas fa-upload" style="color: #053c7d; margin-right: 5px;"></i> Upload a file or photo of your logo</label>
                          <div class="custom-file-upload-wrapper">
                            <input type="file" name="eco_logo_file" id="eco_logo_file" style="display: none;" accept="image/*" onchange="updateFileName(this, 'eco_logo_text')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('eco_logo_file').click()">
                              <span id="eco_logo_text" class="upload-placeholder-text">Upload a file or photo of your logo</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>
                        </div>
                        <div id="ecoLogoDesignOptionsContainer" class="mt-3" style="display: none;">
                          <div class="row">
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Logo Type <span class="text-danger">*</span></label>
                              <select name="eco_logo_type" class="kigdfkjh">
                                <option value="">Select an option</option>
                                <option value="Text Logo">Text Logo</option>
                                <option value="Icon + Text">Icon + Text</option>
                                <option value="Symbol">Symbol</option>
                                <option value="Not Sure">Not Sure</option>
                              </select>
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Preferred Style <span class="text-danger">*</span></label>
                              <select name="eco_logo_style" class="kigdfkjh">
                                <option value="">Select an option</option>
                                <option value="Modern">Modern</option>
                                <option value="Minimalist">Minimalist</option>
                                <option value="Luxury">Luxury</option>
                                <option value="Corporate">Corporate</option>
                                <option value="Creative">Creative</option>
                                <option value="Other">Other</option>
                              </select>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Preferred Colors <span class="text-muted" style="font-weight:normal; font-size:0.85rem;">(Optional)</span></label>
                              <input type="text" name="eco_logo_colors" class="kigdfkjh" placeholder="Any preferred colors for the logo?">
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="zmxncvo">Inspiration <span class="text-danger">*</span></label>
                              <input type="text" name="eco_logo_inspiration" class="kigdfkjh" placeholder="Share links to logos or brands you like">
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12 mb-3">
                              <label class="zmxncvo">Logo Usage</label>
                              <select name="eco_logo_usage" class="kigdfkjh">
                                <option value="">Where will the logo be used?</option>
                                <option value="Website">Website</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Print">Print</option>
                                <option value="Packaging">Packaging</option>
                                <option value="Multiple/All of the above">Multiple / All of the above</option>
                                <option value="Other">Other</option>
                              </select>
                            </div>
                          </div>
                          <div class="row">
                            <div class="col-md-12 mb-3">
                              <label class="zmxncvo">Additional Requirements <span class="text-muted" style="font-weight:normal; font-size:0.85rem;">(Optional)</span></label>
                              <textarea name="eco_logo_additional_requirements" class="oiuwqer" rows="2" placeholder="Any specific ideas, symbols, or requirements?"></textarea>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- 3. Shipping Policy -->
                      <div class="mb-4">
                        <label class="zmxncvo">3. Shipping Policy</label>
                        <?php include __DIR__ . '/includes/shipping-policy-fields.php'; ?>
                      </div>

                      <!-- 4. Refund & Return Policy -->
                      <div class="mb-4">
                        <label class="zmxncvo">4. Refund & Return Policy</label>
                        <?php include __DIR__ . '/includes/refund-policy-fields.php'; ?>
                      </div>

                      <!-- 5. Product Details -->
                      <div class="mb-4">
                        <label class="zmxncvo">5. Product Details</label>

                        <!-- Product Name -->
                        <div class="mb-3">
                          <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Product Name <span class="text-danger">*</span></label>
                          <input type="text" name="eco_prod_name" class="kjhdsf" placeholder="e.g. Men's Slim Fit Casual Shirt" style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                        </div>

                        <!-- Category & Sub-category (2 columns) -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;" class="desktop-2col">
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Category <span class="text-danger">*</span></label>
                            <select name="eco_prod_category" class="kjhdsf" style="border-radius: 10px; height: 44px; padding: 0 15px; font-size: 14px; appearance: auto;">
                              <option value="">Select category</option>
                              <option value="Men's Wear">Men's Wear</option>
                              <option value="Women's Wear">Women's Wear</option>
                              <option value="Kids Wear">Kids Wear</option>
                              <option value="Electronics">Electronics</option>
                              <option value="Home Decor">Home Decor</option>
                              <option value="Beauty & Personal Care">Beauty & Personal Care</option>
                              <option value="Other">Other</option>
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Sub-Category <span class="text-muted" style="text-transform: lowercase; font-weight: normal; font-size: 11px;">(optional)</span></label>
                            <input type="text" name="eco_prod_subcategory" class="kjhdsf" placeholder="e.g. T-Shirts, Kurtas" style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                          </div>
                        </div>

                        <!-- MRP, Selling Price, Stock (3 columns) -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px;" class="desktop-3col">
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">MRP (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="eco_prod_mrp" class="kjhdsf" placeholder="999" style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                          </div>
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Selling Price (₹) <span class="text-danger">*</span></label>
                            <input type="number" name="eco_prod_price" class="kjhdsf" placeholder="799" style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                          </div>
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="eco_prod_stock" class="kjhdsf" placeholder="50" style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                          </div>
                        </div>

                        <!-- SKU & Brand Name (2 columns) -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;" class="desktop-2col">
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">SKU / Product Code <span class="text-muted" style="text-transform: lowercase; font-weight: normal; font-size: 11px;">(optional)</span></label>
                            <input type="text" name="eco_prod_sku" class="kjhdsf" placeholder="e.g. SHRT-BLU-M-001" style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                            <div style="font-size: 11px; color: #888; margin-top: 4px; padding-left: 2px;">Your Internal product ID or barcode</div>
                          </div>
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Brand Name <span class="text-muted" style="text-transform: lowercase; font-weight: normal; font-size: 11px;">(optional)</span></label>
                            <input type="text" name="eco_prod_brand" class="kjhdsf" placeholder="e.g. Raymond, Zara" style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                          </div>
                        </div>

                        <!-- Short Description -->
                        <div class="mb-3">
                          <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Short Description <span class="text-danger">*</span></label>
                          <textarea name="eco_prod_short_desc" class="oiuwqer" rows="2" placeholder="Write 1-2 lines that appear below the product title on the listing page..." style="border-radius: 10px; font-size: 13.5px; padding: 12px 15px;"></textarea>
                          <div style="font-size: 11px; color: #888; margin-top: 4px; padding-left: 2px;">Keep it under 150 characters for best display</div>
                        </div>

                        <!-- Full Description -->
                        <div class="mb-3">
                          <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Full Product Description <span class="text-muted" style="text-transform: lowercase; font-weight: normal; font-size: 11px;">(optional)</span></label>
                          <textarea name="eco_prod_full_desc" class="oiuwqer" rows="3" placeholder="Detailed description — material, fit, usage, features, etc." style="border-radius: 10px; font-size: 13.5px; padding: 12px 15px;"></textarea>
                        </div>



                        <!-- Product Images -->
                        <div class="mb-3">
                          <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Product images</label>
                          <div style="border: 2px dashed #053c7d; border-radius: 12px; padding: 20px; text-align: center; background: #fdfaf6; cursor: pointer; position: relative;" onclick="document.getElementById('eco_prod_images').click()">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 24px; color: #053c7d; margin-bottom: 8px;"></i>
                            <div style="font-size: 13px; font-weight: 600; color: #333;">Drag & drop product images here, or click to browse</div>
                            <div style="font-size: 10.5px; color: #777; margin-top: 4px;">Recommended: square images, min 800x800px · JPG, PNG · Max 5MB each</div>
                            <input type="file" name="eco_prod_images[]" id="eco_prod_images" style="display: none;" multiple accept="image/*" onchange="handleProductImagesUpload(this)">
                          </div>
                          <div id="productImagesList" style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px;"></div>
                        </div>

                        <!-- Product Video Link -->
                        <div class="mb-2">
                          <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Product Video Link <span class="text-muted" style="text-transform: lowercase; font-weight: normal; font-size: 11px;">(optional)</span></label>
                          <input type="text" name="eco_prod_video" class="kjhdsf" placeholder="https://youtube.com/..." style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px;">
                          <div style="font-size: 11px; color: #888; margin-top: 4px; padding-left: 2px;">YouTube or Drive link for product demo video</div>
                        </div>
                      </div>
                    </div>

                    <div class="wizard-nav">
                      <button type="button" class="btn-nav-prev" onclick="wizardBack(3)">&larr; Back</button>
                      <button type="button" class="btn-save-draft pdm-draft-btn" style="display: none;" onclick="saveDraft()"><i class="fas fa-save"></i> Save Draft</button>
                      <button type="button" class="btn-nav-next" onclick="wizardNext(3)">Next &rarr;</button>
                    </div>
                  </div>

                  <!-- ===== STEP 4 : Marketing, Legal & Submit ===== -->
                  <div class="form-step-panel" id="step4">

                    <!-- ===== WEBSITE REQUIREMENT FLOW (STEP 4) ===== -->
                    <div id="sectionWebsiteFieldsStep4" style="display: none;">
                      <div class="step-section-title"><i class="fas fa-laptop-code" style="color: #053c7d; margin-right: 8px;"></i> Website Integrations</div>
                      <div class="step-section-sub">Configure reviews, contact info, social links, and competitor references.</div>

                      <div class="mb-4">
                        <label class="zmxncvo">5. Review / Rating System</label>
                        <div class="option-card-grid">
                          <label class="option-card">
                            <input type="radio" name="web_rating" value="Yes, need reviews/rating system" onchange="handleOptionCardChange(this); if(this.checked) $('#webRatingLinkContainer').slideDown(200); else $('#webRatingLinkContainer').slideUp(200);">
                            <i class="fas fa-star"></i>
                            <span>Reviews system needed</span>
                          </label>
                          <label class="option-card">
                            <input type="radio" name="web_rating" value="No reviews needed" onchange="handleOptionCardChange(this); $('#webRatingLinkContainer').slideUp(200);">
                            <i class="fas fa-times-circle"></i>
                            <span>No reviews needed</span>
                          </label>
                        </div>
                        <div id="webRatingLinkContainer" class="mt-2" style="display: none;">
                          <input type="text" name="web_rating_link" class="kjhdsf mb-2" placeholder="Paste a link here">
                          <div class="custom-file-upload-wrapper mt-2">
                            <input type="file" name="web_rating_file" id="web_rating_file" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf,.png,.jpg,.jpeg" onchange="updateFileName(this, 'web_rating_text')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_rating_file').click()">
                              <span id="web_rating_text" class="upload-placeholder-text">Upload your file directly</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>
                        </div>
                      </div>

                      <div class="mb-4">
                        <label class="zmxncvo">6. Contect information</label>
                        <?php 
                        $pdm_hide_address_hours = true;
                        include __DIR__ . '/includes/contact-info-fields.php'; 
                        unset($pdm_hide_address_hours);
                        ?>
                      </div>

                      <div class="mb-4">
                        <label class="zmxncvo">7. Social Media Links</label>
                        <input type="text" name="web_social_fb" class="kjhdsf mb-2" placeholder="Facebook URL">
                        <input type="text" name="web_social_ig" class="kjhdsf mb-2" placeholder="Instagram URL">
                        <input type="hidden" name="web_social_gmb" class="kjhdsf mb-2" placeholder="GMB URL">
                        <input type="text" name="web_social_other" class="kjhdsf mb-2" placeholder="Other URLs">
                      </div>

                      <div class="mb-4">
                        <label class="zmxncvo">8. Standard Legal Pages</label>
                        <div class="option-card-grid">
                          <label class="option-card">
                            <input type="radio" name="web_legal" value="I have a content" onchange="handleOptionCardChange(this); toggleDriveLink(this.value)">
                            <i class="fas fa-file-alt"></i>
                            <span>I have a content</span>
                          </label>
                          <label class="option-card">
                            <input type="radio" name="web_legal" value="Help me to generate a content" onchange="handleOptionCardChange(this); toggleDriveLink(this.value)">
                            <i class="fas fa-magic"></i>
                            <span>Help me to generate a content</span>
                          </label>
                        </div>
                        <div id="driveLinkContainer" class="mt-2" style="display: none;">
                          <div class="custom-file-upload-wrapper mb-2">
                            <input type="file" name="web_legal_file_privacy" id="web_legal_file_privacy" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'web_legal_text_privacy')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_legal_file_privacy').click()">
                              <span id="web_legal_text_privacy" class="upload-placeholder-text">Upload your Privacy Policy file</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>
                          
                          <div class="custom-file-upload-wrapper mb-2">
                            <input type="file" name="web_legal_file_terms" id="web_legal_file_terms" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'web_legal_text_terms')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_legal_file_terms').click()">
                              <span id="web_legal_text_terms" class="upload-placeholder-text">Upload your Terms & Conditions file</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>

                          <div class="custom-file-upload-wrapper">
                            <input type="file" name="web_legal_file_disclaimer" id="web_legal_file_disclaimer" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'web_legal_text_disclaimer')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_legal_file_disclaimer').click()">
                              <span id="web_legal_text_disclaimer" class="upload-placeholder-text">Upload your Disclaimer file</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>
                          <small class="text-muted d-block mt-1" style="font-size: 12px; padding-left: 5px;">Supported formats: PDF, Word, Text, or ZIP.</small>
                        </div>
                        <div id="generateContentContainer" class="mt-3" style="display: none;">
                          <div class="mb-3">
                            <label class="zmxncvo">Website URL</label>
                            <input type="text" name="web_content_tone" class="kjhdsf mt-2" placeholder="Paste your website URL here">
                          </div>
                          <div class="mb-3">
                            <label class="zmxncvo">Company information <span class="text-muted" style="font-weight:normal; font-size:0.85rem;">(Optional)</span></label>
                            <textarea name="web_generate_content_desc" class="oiuwqer mt-2" rows="3" placeholder="Tell us about your business, target audience, or any specific points you want included."></textarea>
                          </div>
                        </div>
                      </div>

                      <div class="mb-4">
                        <label class="zmxncvo">9. Reference / Competitor Websites</label>
                        <input type="text" name="web_references" class="kjhdsf" placeholder="Reference url">
                      </div>
                    </div>

                    <!-- ===== E-COMMERCE SETUP FLOW (STEP 4) ===== -->
                    <div id="sectionRazorpayFieldsStep4" style="display: none;">
                      <div class="step-section-title"><i class="fas fa-shopping-cart" style="color: #053c7d; margin-right: 8px;"></i> E-Commerce Marketing & Details</div>
                      <div class="step-section-sub">Configure rating systems, contact details, social links, legal documents, coupons, and discounts.</div>

                      <!-- 6. Review / Rating System -->
                      <div class="mb-4">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                          <div style="background: #e8f0fe; color: #1a73e8; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-star" style="font-size: 12px;"></i>
                          </div>
                          <h6 style="margin: 0; font-weight: 700; color: #053c7d; font-size: 1.05rem;">Review & rating system</h6>
                        </div>
                        <div style="font-size: 11.5px; color: #666; margin-bottom: 20px;">Configure how customers rate and review products on the store.</div>

                        <label class="zmxncvo">6. Do you accept reviews? <span class="text-danger">*</span></label>
                        <div class="option-card-grid">
                          <label class="option-card">
                            <input type="radio" name="eco_rating" value="No reviews needed" onchange="handleOptionCardChange(this)">
                            <i class="fas fa-times"></i>
                            <span style="font-size: 14px; font-weight: 600;">No reviews</span>
                            <span style="font-size: 11px; color: #888;">needed</span>
                          </label>
                          <label class="option-card">
                            <input type="radio" name="eco_rating" value="Basic rating only" onchange="handleOptionCardChange(this)">
                            <i class="fas fa-star"></i>
                            <span style="font-size: 14px; font-weight: 600;">Basic rating</span>
                            <span style="font-size: 11px; color: #888;">Stars only, no text</span>
                          </label>
                          <label class="option-card">
                            <input type="radio" name="eco_rating" value="Full review system" onchange="handleOptionCardChange(this)">
                            <i class="fas fa-star-half-alt"></i>
                            <span style="font-size: 14px; font-weight: 600;">Full review</span>
                            <span style="font-size: 11px; color: #888;">Stars + text + media</span>
                          </label>
                        </div>


                      </div>

                      <!-- 7. Contact Info to display on site -->
                      <div class="mb-4">
                        <label class="zmxncvo">7. Contact Information</label>
                        <?php include __DIR__ . '/includes/contact-info-fields.php'; ?>
                      </div>

                      <!-- 8. Social Media Links -->
                      <div class="mb-4">
                        <label class="zmxncvo">8. Social Media Links</label>
                        <input type="text" name="eco_social_fb" class="kjhdsf mb-2" placeholder="Facebook URL">
                        <input type="text" name="eco_social_ig" class="kjhdsf mb-2" placeholder="Instagram URL">
                        <input type="hidden" name="eco_social_gmb" class="kjhdsf mb-2" placeholder="Google My Business URL">
                        <input type="text" name="eco_social_other" class="kjhdsf mb-2" placeholder="Other URLs">
                      </div>

                      <!-- 9. Standard Legal Pages -->
                      <div class="mb-4">
                        <!-- Header -->
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">
                          <i class="fas fa-file-alt" style="font-size:15px; color:#053c7d;"></i>
                          <span style="font-size:1rem; font-weight:700; color:#053c7d;">Standard legal pages</span>

                        </div>
                        <p style="font-size:12.5px; color:#777; margin:0 0 14px 25px; line-height:1.5;">Select the legal pages you want included on your website. These protect your business and build trust with customers.</p>

                        <!-- Privacy Policy -->
                        <label class="std-legal-card" style="display:flex; align-items:flex-start; gap:14px; border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; cursor:pointer; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <span class="slc-box" style="width:20px; height:20px; border:2px solid #d1d5db; border-radius:5px; flex-shrink:0; margin-top:2px; display:flex; align-items:center; justify-content:center; transition:all 0.18s ease; background:#fff;">
                            <i class="fas fa-check" style="font-size:11px; color:#fff; display:none;"></i>
                          </span>
                          <input type="checkbox" name="eco_legal[]" value="Privacy Policy" class="slc-check" style="position:absolute; opacity:0; width:0; height:0;">
                          <div style="display:flex; gap:12px; align-items:flex-start; flex:1;">
                            <i class="fas fa-shield-alt" style="font-size:16px; color:#053c7d; margin-top:2px; flex-shrink:0;"></i>
                            <div>
                              <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:3px;">Privacy policy</div>
                              <div style="font-size:12px; color:#6b7280; line-height:1.5;">Explains how you collect, use, and protect customer data. Required by law in most countries (GDPR, Indian IT Act, etc.).</div>
                            </div>
                          </div>
                        </label>

                        <!-- Terms & Conditions -->
                        <label class="std-legal-card" style="display:flex; align-items:flex-start; gap:14px; border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; cursor:pointer; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <span class="slc-box" style="width:20px; height:20px; border:2px solid #d1d5db; border-radius:5px; flex-shrink:0; margin-top:2px; display:flex; align-items:center; justify-content:center; transition:all 0.18s ease; background:#fff;">
                            <i class="fas fa-check" style="font-size:11px; color:#fff; display:none;"></i>
                          </span>
                          <input type="checkbox" name="eco_legal[]" value="Terms &amp; Conditions" class="slc-check" style="position:absolute; opacity:0; width:0; height:0;">
                          <div style="display:flex; gap:12px; align-items:flex-start; flex:1;">
                            <i class="fas fa-file-contract" style="font-size:16px; color:#053c7d; margin-top:2px; flex-shrink:0;"></i>
                            <div>
                              <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:3px;">Terms &amp; conditions</div>
                              <div style="font-size:12px; color:#6b7280; line-height:1.5;">Defines the rules of use, purchase policies, refunds, and the legal agreement between you and your customers.</div>
                            </div>
                          </div>
                        </label>

                        <!-- Disclaimer -->
                        <label class="std-legal-card" style="display:flex; align-items:flex-start; gap:14px; border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:0; cursor:pointer; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <span class="slc-box" style="width:20px; height:20px; border:2px solid #d1d5db; border-radius:5px; flex-shrink:0; margin-top:2px; display:flex; align-items:center; justify-content:center; transition:all 0.18s ease; background:#fff;">
                            <i class="fas fa-check" style="font-size:11px; color:#fff; display:none;"></i>
                          </span>
                          <input type="checkbox" name="eco_legal[]" value="Disclaimer" class="slc-check" style="position:absolute; opacity:0; width:0; height:0;">
                          <div style="display:flex; gap:12px; align-items:flex-start; flex:1;">
                            <i class="fas fa-exclamation-circle" style="font-size:16px; color:#053c7d; margin-top:2px; flex-shrink:0;"></i>
                            <div>
                              <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:3px;">Disclaimer</div>
                              <div style="font-size:12px; color:#6b7280; line-height:1.5;">Limits your liability for product results, third-party links, or information accuracy on your site.</div>
                            </div>
                          </div>
                        </label>

                        <!-- Footer note -->
                        <div style="display:flex; align-items:center; gap:8px; background:#f0f4ff; border-radius:10px; padding:10px 14px; margin-top:14px;">
                          <i class="fas fa-info-circle" style="color:#1a73e8; font-size:13px; flex-shrink:0;"></i>
                          <span style="font-size:11.5px; color:#555; line-height:1.5;">We'll generate these pages based on your business details. You can review and edit them before publishing.</span>
                        </div>
                      </div>

                      <!-- 10. Reference / Competitor Websites -->
                      <div class="mb-4">
                        <label class="zmxncvo">10. Reference / Competitor Websites</label>
                        <input type="text" name="eco_references" class="kjhdsf" placeholder="Reference url">
                      </div>

                      <!-- 11. Coupon Code or Discount -->
                      <div class="mb-4">
                        <label class="zmxncvo">11. Coupon Code / Discount</label>

                        <div id="ecoCouponDetailsContainer" class="mt-2">
                          
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; margin-top:0;">Discount Type</label>
                            <div class="pill-group multi-select" data-name="eco_coupon_type">
                              <input type="hidden" name="eco_coupon_type" value="">
                              <div class="pill-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; width: 100%;">
                                <div class="pill-item" data-value="Flat Amount (₹)">Flat Amount (₹)</div>
                                <div class="pill-item" data-value="Percentage (%)">Percentage (%)</div>
                                <div class="pill-item" data-value="Free Shipping">Free Shipping</div>
                                <div class="pill-item" data-value="Buy 1 Get 1">Buy 1 Get 1</div>
                              </div>
                            </div>
                          </div>

                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; margin-top:0;">Sample Coupon Code</label>
                            <input type="text" name="eco_coupon_sample" class="kjhdsf" placeholder="e.g. SAVE10, WELCOME50">
                          </div>

                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; margin-top:0;">Applicable On</label>
                            <div class="pill-group" data-name="eco_coupon_applicable">
                              <input type="hidden" name="eco_coupon_applicable" value="">
                              <div class="pill-grid" style="display: grid; grid-template-columns: repeat(1, 1fr); gap: 10px; width: 100%;">
                                <div class="pill-item" data-value="All Products">All Products</div>
                                <div class="pill-item" data-value="Specific Category">Specific Category</div>
                                <div class="pill-item" data-value="Minimum Order Value">Minimum Order Value</div>
                              </div>
                            </div>
                          </div>

                          <div class="mb-2">
                            <label class="zmxncvo" style="font-size: 0.85rem; margin-top:0;">Minimum Order Value <span class="text-muted" style="font-weight:normal;">(if applicable)</span></label>
                            <input type="text" name="eco_coupon_min_val" class="kjhdsf" placeholder="e.g. ₹999">
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Captcha -->
                    <hr style="border-color:#f0f0f0; margin: 28px 0;">
                    <div class="my-3">
                      <?php if (pdm_recaptcha_enabled()): ?>
                      <div class="mb-3 d-flex justify-content-start">
                         <div id="contactRecaptcha"></div>
                      </div>
                      <?php elseif (pdm_captcha_enabled()): ?>
                      <?php $suffix = '_contact'; include __DIR__ . '/includes/captcha-field.php'; ?>
                      <?php endif; ?>
                    </div>

                    <div class="mb-4" style="margin-left: 5px;">
                      <label style="cursor: pointer; display: flex; align-items: center; gap: 10px; margin-bottom: 0; font-size: 15px; font-weight: 500; color: #333;">
                        <input type="checkbox" name="accepted_terms" required style="width: 18px; height: 18px; cursor: pointer;"> I have Accepted the <a href="https://performdigimonetize.com/terms-and-conditions" target="_blank" style="color: #053c7d; text-decoration: underline;">terms & Condition</a> and <a href="https://performdigimonetize.com/privacy-policy" target="_blank" style="color: #053c7d; text-decoration: underline;">privacy policy</a> .
                      </label>
                    </div>

                    <div class="wizard-nav">
                      <button type="button" class="btn-nav-prev" onclick="wizardBack(4)">&larr; Back</button>
                      <button type="button" class="btn-save-draft pdm-draft-btn" style="display: none;" onclick="saveDraft()"><i class="fas fa-save"></i> Save Draft</button>
                      <button type="submit" class="btn-nav-submit" id="contactSubmitBtn" name="submitContact" <?= pdm_captcha_enabled() ? 'disabled' : '' ?>>
                        &#10003; Submit Requirements
                      </button>
                    </div>
                  </div>

                </form>
            </div>
          </div>
        </div>

      </div>

      <?php include "footer.php" ?>
    </div>
  </div>

  <div class="whatsapp_call d-block "> <a href="https://api.whatsapp.com/send?phone=918287892340&amp;text=I%27m%20interested%20in%20your%20digital%20marketing%20services" rel="nofollow" onclick="dataLayer.push({'event': 'whatsapp-click'});"><img src="images/whatsapp-icon.png" alt=""> </a> </div>

</body>

<script src="assets/js/tweenmax.min.js"></script>
<?php if (empty($GLOBALS['pdm_jquery_loaded'])): ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php $GLOBALS['pdm_jquery_loaded'] = true; endif; ?>
<script src="assets/js/jquery-migrate-3.0.0.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/chart.js"></script>
<script src="assets/js/ScrollMagic.min.js"></script>
<script src="assets/js/animation.gsap.min.js"></script>
<script src="assets/js/debug.addIndicators.min.js"></script>
<script src='assets/js/owl.carousel.js'></script>
<script src='assets/js/aos.js'></script>
<script src='assets/js/custom.js'></script>
<script src='assets/js/menu.js'></script>
<script src="assets/js/jquery.counterup.min.js"></script>
<script src="assets/js/waypoints.min.js"></script>
<script src="assets/js/typed.min.js"></script>
<script src="assets/js/jquery.easypiechart.min.js"></script>
<script src="assets/js/SmoothScroll.min.js"></script>
<script type="text/javascript">
    $(function() {
        AOS.init({
            offset: 100,
            duration: 700,
            easing: "ease-in",
            once: !0
        });
        window.addEventListener('load', AOS.refresh);
    });
</script>

<script>
window.pdmPhoneVerified = <?= $verified ? 'true' : 'false' ?>;
function updateFileName(input, textId) {
    var textSpan = document.getElementById(textId);
    if (!textSpan) return;
    
    if (input.files && input.files.length > 0) {
        var filename = input.files[0].name;
        textSpan.textContent = filename;
        textSpan.classList.add('has-file');
    } else {
        var defaultPlaceholder = "Upload a file or photo of your logo";
        if (input.name === 'web_legal_file') {
            defaultPlaceholder = "Upload your content file directly";
        }
        textSpan.textContent = defaultPlaceholder;
        textSpan.classList.remove('has-file');
    }
}

var contactRecaptchaWidgetId = null;
var CONTACT_RECAPTCHA_SITEKEY = <?= json_encode(pdm_recaptcha_site_key(), JSON_THROW_ON_ERROR) ?>;

function enableContactSubmitBtn() {
    var btn = document.getElementById('contactSubmitBtn');
    if (btn) {
        btn.disabled = false;
    }
}

function initContactRecaptcha() {
    var el = document.getElementById('contactRecaptcha');
    if (!el || el.getAttribute('data-rendered') === '1') {
        return;
    }
    el.setAttribute('data-rendered', '1');
    contactRecaptchaWidgetId = grecaptcha.render('contactRecaptcha', {
        sitekey: CONTACT_RECAPTCHA_SITEKEY,
        callback: enableContactSubmitBtn
    });
}

function getContactRecaptchaToken() {
    if (contactRecaptchaWidgetId !== null && typeof grecaptcha !== 'undefined') {
        var token = grecaptcha.getResponse(contactRecaptchaWidgetId);
        if (token) {
            return token;
        }
    }
    var ta = document.querySelector('#requirementsForm textarea[name="g-recaptcha-response"]');
    return ta ? ta.value : '';
}

// ===== WIZARD NAVIGATION =====
function wizardUpdateUI(step) {
    window.pdmCurrentStep = step;
    // Hide all panels, show active
    document.querySelectorAll('.form-step-panel').forEach(function(p) { p.classList.remove('active'); });
    document.getElementById('step' + step).classList.add('active');

    // Update circles and connectors
    for (var i = 1; i <= 4; i++) {
        var circle = document.getElementById('wizCircle' + i);
        var item   = document.getElementById('wizItem'  + i);
        if (circle && item) {
            circle.classList.remove('is-active', 'is-done');
            item.classList.remove('is-active', 'is-done');
            if (i < step) {
                circle.classList.add('is-done');
                item.classList.add('is-done');
            } else if (i === step) {
                circle.classList.add('is-active');
                item.classList.add('is-active');
            }
        }
    }
    // Connectors
    for (var j = 1; j <= 3; j++) {
        var conn = document.getElementById('wizConn' + j);
        if (conn) { conn.classList.toggle('filled', j < step); }
    }

    window.scrollTo({ top: document.getElementById('formContainer').offsetTop - 80, behavior: 'smooth' });
}

function wizardNext(currentStep) {
    // Basic validation for step 1
    if (currentStep === 1) {
        var fn = document.getElementById('req_firstName').value.trim();
        var em = document.getElementById('req_email').value.trim();
        var ph = document.getElementById('req_phone').value.trim();
        if (!fn) { alert('Please enter your First Name.'); document.getElementById('req_firstName').focus(); return; }
        if (!em) { alert('Please enter your Email Address.'); document.getElementById('req_email').focus(); return; }
        if (!ph) { alert('Please enter your Phone Number.'); document.getElementById('req_phone').focus(); return; }

        if (!window.pdmPhoneVerified) {
            sendOtpAndShowModal(ph, em, fn);
            return;
        }
    }
    
    // Validation for step 2 (Force selecting website or e-commerce)
    if (currentStep === 2) {
        var ft = document.getElementById('form_type').value;
        if (!ft) {
            alert('Please select either Website Requirement or E-Commerce Requirement.');
            return;
        }
    }
    
    wizardUpdateUI(currentStep + 1);
}

function wizardBack(currentStep) {
    wizardUpdateUI(currentStep - 1);
}

// Card click handler for Radio / Checkbox inputs
function handleOptionCardChange(inputEl) {
    var $input = $(inputEl);
    if ($input.attr('type') === 'radio') {
        $input.closest('.option-card-grid').find('.option-card').removeClass('selected');
        if ($input.is(':checked')) {
            $input.closest('.option-card').addClass('selected');
        }
    } else {
        if ($input.is(':checked')) {
            $input.closest('.option-card').addClass('selected');
        } else {
            $input.closest('.option-card').removeClass('selected');
        }
    }
}

// Hero selector toggles
function toggleFormTypeSelection(type) {
    if (type === 'website') {
        $('#heroWebsite').addClass('selected');
        $('#heroEcommerce').removeClass('selected');
        
        // Show Website fields for steps 3 and 4, hide E-commerce
        $('#sectionWebsiteFieldsStep3').show();
        $('#sectionWebsiteFieldsStep4').show();
        $('#sectionRazorpayFieldsStep3').hide();
        $('#sectionRazorpayFieldsStep4').hide();
        
        // Set form_type based on current sub-choice if selected, else leave as 'Website Requirement'
        var sub = window.pdmWebsiteSub;
        if (sub) {
            selectWebsiteSub(sub, true);
        } else {
            $('#sitHaveWebsite').removeClass('selected');
            $('#sitNewWebsite').removeClass('selected');
            $('#websiteUrlContainer').hide();
            $('#form_type').val('Website Requirement');
        }
    } else {
        $('#heroEcommerce').addClass('selected');
        $('#heroWebsite').removeClass('selected');
        
        // Show E-commerce fields for steps 3 and 4, hide Website
        $('#sectionRazorpayFieldsStep3').show();
        $('#sectionRazorpayFieldsStep4').show();
        $('#sectionWebsiteFieldsStep3').hide();
        $('#sectionWebsiteFieldsStep4').hide();
        
        $('#form_type').val('E-Commerce Requirement');
    }
}

function selectWebsiteSub(choice, noScroll) {
    window.pdmWebsiteSub = choice;
    if (choice === 'have') {
        $('#sitHaveWebsite').addClass('selected');
        $('#sitNewWebsite').removeClass('selected');
        $('#form_type').val('Website Requirement - Already Have a Website');
        $('#websiteUrlContainer').slideDown(200);
        $('#newWebsiteTypeContainer').slideUp(200);
        $('#logo_req_label').html('3. Logo Requirement *');
        $('#content_req_label').html('4. Brief your business');
    } else {
        $('#sitNewWebsite').addClass('selected');
        $('#sitHaveWebsite').removeClass('selected');
        $('#form_type').val('Website Requirement - Need a New Website');
        $('#websiteUrlContainer').slideUp(200);
        $('#newWebsiteTypeContainer').slideDown(200);
        $('#logo_req_label').html('5. Logo Requirement *');
        $('#content_req_label').html('6. Brief your business');
    }
}

function toggleOtherWebsiteType(val) {
    if (val === 'Other') {
        $('#otherWebsiteTypeContainer').slideDown(200);
    } else {
        $('#otherWebsiteTypeContainer').slideUp(200);
    }
}

function toggleDriveLink(val) {
    if (val === 'I have a content') {
        $('#driveLinkContainer').slideDown(200);
        $('#generateContentContainer').slideUp(200);
    } else if (val === 'Help me to generate a content') {
        $('#driveLinkContainer').slideUp(200);
        $('#generateContentContainer').slideDown(200);
    } else {
        $('#driveLinkContainer').slideUp(200);
        $('#generateContentContainer').slideUp(200);
    }
}

function toggleLogoUpload(val) {
    if (val === 'I have a logo') {
        $('#logoUploadContainer').slideDown(200);
        $('#logoDesignOptionsContainer').slideUp(200);
    } else if (val === 'I need logo designing') {
        $('#logoUploadContainer').slideUp(200);
        $('#logoDesignOptionsContainer').slideDown(200);
    } else {
        $('#logoUploadContainer').slideUp(200);
        $('#logoDesignOptionsContainer').slideUp(200);
    }
}

function toggleEcoLogoUpload(val) {
    if (val === 'I have a logo') {
        $('#ecoLogoUploadContainer').slideDown(200);
        $('#ecoLogoDesignOptionsContainer').slideUp(200);
    } else if (val === 'I need logo designing') {
        $('#ecoLogoUploadContainer').slideUp(200);
        $('#ecoLogoDesignOptionsContainer').slideDown(200);
    } else {
        $('#ecoLogoUploadContainer').slideUp(200);
        $('#ecoLogoDesignOptionsContainer').slideUp(200);
    }
}

function toggleEcoRatingOptions(val) {
    if (val === 'Basic rating only') {
        $('#ecoRatingBasicContainer').slideDown(200);
        $('#ecoRatingFullContainer').slideUp(200);
    } else if (val === 'Full review system') {
        $('#ecoRatingBasicContainer').slideUp(200);
        $('#ecoRatingFullContainer').slideDown(200);
    } else {
        $('#ecoRatingBasicContainer').slideUp(200);
        $('#ecoRatingFullContainer').slideUp(200);
    }
}

function toggleEcoShippingPolicy(checked) {
    if (checked) {
        $('#ecoShippingPolicyPanel').slideDown(300);
    } else {
        $('#ecoShippingPolicyPanel').slideUp(300);
    }
}

function toggleEcoRefundPolicy(checked) {
    if (checked) {
        $('#ecoRefundPolicyPanel').slideDown(300);
    } else {
        $('#ecoRefundPolicyPanel').slideUp(300);
    }
}

function handleProductImagesUpload(input) {
    var list = document.getElementById('productImagesList');
    list.innerHTML = '';
    if (input.files && input.files.length > 0) {
        for (var i = 0; i < input.files.length; i++) {
            var file = input.files[i];
            var reader = new FileReader();
            reader.onload = (function(f) {
                return function(e) {
                    var item = document.createElement('div');
                    item.style.position = 'relative';
                    item.style.width = '60px';
                    item.style.height = '60px';
                    item.style.borderRadius = '8px';
                    item.style.overflow = 'hidden';
                    item.style.border = '1px solid #ddd';
                    
                    var img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'cover';
                    
                    item.appendChild(img);
                    list.appendChild(item);
                };
            })(file);
            reader.readAsDataURL(file);
        }
    }
}

function getContactInfoText() {
    // Find the visible active contact section (website or ecommerce)
    var $activeSection = $('#sectionWebsiteFieldsStep4:visible, #sectionRazorpayFieldsStep4:visible').first();
    var $ctx = $activeSection.length ? $activeSection : $(document);
    var contactText = "";
    $ctx.find('.cib-toggle').each(function() {
        if (!$(this).is(':checked')) return;
        var $block = $(this).closest('.contact-info-block');
        var panelName = $(this).attr('name');
        if (panelName === 'contact_phone_enabled') {
            var primCode = $block.find('select').eq(0).val();
            var altCode  = $block.find('select').eq(1).val();
            var prim = $block.find('input[name="contact_phone_primary"]').val();
            var alt  = $block.find('input[name="contact_phone_alternate"]').val();
            if (prim) contactText += '   Phone: ' + primCode + ' ' + prim;
            if (alt)  contactText += ' (Alt: ' + altCode + ' ' + alt + ')';
            if (prim || alt) contactText += '\n';
        } else if (panelName === 'contact_email_enabled') {
            var em  = $block.find('input[name="contact_email_business"]').val();
            var ea  = $block.find('input[name="contact_email_alternate"]').val();
            if (em) contactText += '   Email: ' + em;
            if (ea) contactText += ' (Alt: ' + ea + ')';
            if (em || ea) contactText += '\n';
        } else if (panelName === 'contact_address_enabled') {
            var st   = $block.find('input[name="contact_address_street"]').val();
            var city = $block.find('input[name="contact_address_city"]').val();
            var state= $block.find('input[name="contact_address_state"]').val();
            var pin  = $block.find('input[name="contact_address_pin"]').val();
            var cntry= $block.find('input[name="contact_address_country"]').val();
            contactText += '   Address: ' + st;
            if (city)  contactText += ', ' + city;
            if (state) contactText += ', ' + state;
            if (pin)   contactText += ' - ' + pin;
            if (cntry) contactText += ', ' + cntry;
            contactText += '\n';
        } else if (panelName === 'contact_whatsapp_enabled') {
            contactText += '   WhatsApp: ' + $block.find('input[name="contact_whatsapp_number"]').val() + '\n';
        } else if (panelName === 'contact_hours_enabled') {
            var open  = $block.find('input[name="contact_hours_opening"]').val();
            var close = $block.find('input[name="contact_hours_closing"]').val();
            var days  = $block.find('input[name="contact_hours_days"]').val();
            contactText += '   Business Hours: ' + open + ' to ' + close;
            if (days) contactText += ' (' + days + ')';
            contactText += '\n';
        }
    });
    if (!contactText) contactText = '   No contact details selected.\n';
    return contactText;
}

$(document).ready(function() {
    if (window.pdmPhoneVerified) {
        $('.pdm-draft-btn').show();
    }

    // Contact Info toggle — class-based, works even when included twice
    $(document).on('change', '.cib-toggle', function() {
        var $panel = $(this).closest('.contact-info-block').find('.cib-panel');
        if ($(this).is(':checked')) {
            $panel.slideDown(300);
        } else {
            $panel.slideUp(300);
        }
    });

    // Standard Legal Card toggle
    $(document).on('click', '.std-legal-card', function(e) {
        var $card = $(this);
        var $check = $card.find('.slc-check');
        $check.prop('checked', !$check.prop('checked'));
        if ($check.prop('checked')) {
            $card.addClass('slc-selected');
        } else {
            $card.removeClass('slc-selected');
        }
    });
    // Init selected state from pre-checked defaults
    $('.std-legal-card').each(function() {
        if ($(this).find('.slc-check').prop('checked')) {
            $(this).addClass('slc-selected');
        }
    });

    // Pill Selection Logic
    $(document).on('click', '.pill-group:not(.multi-select) .pill-item', function() {
        var $group = $(this).closest('.pill-group');
        $group.find('.pill-item').removeClass('selected');
        $(this).addClass('selected');
        var val = $(this).attr('data-value');
        $group.find('input[type="hidden"]').val(val);

        if ($group.attr('data-name') === 'return_accept') {
            if (val === 'Yes, accept returns') {
                $('#returnDetailsContainer').slideDown(300);
            } else {
                $('#returnDetailsContainer').slideUp(300);
            }
        }

        if ($group.attr('data-name') === 'eco_coupon_enable') {
            if (val === 'Yes') {
                $('#ecoCouponDetailsContainer').slideDown(300);
            } else {
                $('#ecoCouponDetailsContainer').slideUp(300);
            }
        }
    });

    // Multi-select Pill Logic
    $(document).on('click', '.pill-group.multi-select .pill-item', function() {
        var $group = $(this).closest('.pill-group');
        $(this).toggleClass('selected');
        
        var selectedVals = [];
        $group.find('.pill-item.selected').each(function() {
            selectedVals.push($(this).attr('data-value'));
        });
        $group.find('input[type="hidden"]').val(selectedVals.join(', '));
    });

    // Charge Card Selection Logic
    $(document).on('click', '.charge-card-grid .charge-card', function() {
        var $grid = $(this).closest('.charge-card-grid');
        $grid.find('.charge-card').removeClass('selected');
        $(this).addClass('selected');
        $grid.find('input[type="hidden"]').val($(this).attr('data-value'));
    });

    // Dynamic Offer Cards Logic Removed
    const PDM_USE_GOOGLE_CAPTCHA = <?= pdm_recaptcha_enabled() ? 'true' : 'false' ?>;
    const PDM_USE_STATIC_CAPTCHA = <?= (pdm_captcha_enabled() && pdm_captcha_mode() !== 'google') ? 'true' : 'false' ?>;

    // Apply card checks on load
    $('.option-card input:checked').each(function() {
        $(this).closest('.option-card').addClass('selected');
    });

    $('#requirementsForm').on('submit', function(e) {
        e.preventDefault();

        var captchaResponse = '';
        if (PDM_USE_GOOGLE_CAPTCHA) {
            captchaResponse = getContactRecaptchaToken();
            if (!captchaResponse) {
                alert('Please verify you are not a robot.');
                return;
            }
        }

        if (PDM_USE_STATIC_CAPTCHA && !$('#static_human_check_contact').is(':checked')) {
            alert('Please confirm you are not a robot.');
            return;
        }

        var formType = $('#form_type').val();
        var detailsText = "FORM TYPE: " + formType + "\n";
        detailsText += "========================================\n\n";

        if (formType.indexOf('Website Requirement') === 0) {
            if (formType.includes('Already Have a Website')) {
                var existingUrl = $('input[name="web_existing_url"]').val().trim();
                detailsText += "EXISTING WEBSITE: " + (existingUrl ? existingUrl : "Not provided") + "\n\n";
            }
            detailsText += "1. LOGO PREFERENCE:\n";
            var logoPref = $('input[name="web_logo"]:checked').val();
            detailsText += "   Option Selected: " + logoPref + "\n";
            if (logoPref === 'I have a logo') {
                var fileInput = $('#web_logo_file')[0];
                if (fileInput && fileInput.files.length > 0) {
                    detailsText += "   Logo File: " + fileInput.files[0].name + " (uploading...)\n\n";
                } else {
                    detailsText += "   Logo File: None selected\n\n";
                }
            } else {
                detailsText += "\n";
            }

            detailsText += "2. STANDARD CONTENT PAGES NEEDED:\n";
            var contentPages = [];
            $('input[name="web_content[]"]:checked').each(function() {
                contentPages.push($(this).val());
            });
            detailsText += "   Pages Selected: " + (contentPages.length ? contentPages.join(', ') : 'None') + "\n";
            detailsText += "   Comments: " + $('textarea[name="web_content_comment"]').val() + "\n\n";

            detailsText += "3. REVIEW / RATING SYSTEM:\n";
            detailsText += "   Selected Option: " + $('input[name="web_rating"]:checked').val() + "\n";
            if ($('input[name="web_rating"]:checked').val() === 'Yes, need reviews/rating system') {
                detailsText += "   Link: " + $('input[name="web_rating_link"]').val() + "\n";
            }
            detailsText += "\n";

            detailsText += "4. CONTACT INFORMATION TO DISPLAY ON SITE:\n";
            detailsText += getContactInfoText() + "\n";

            detailsText += "5. SOCIAL MEDIA LINKS:\n";
            detailsText += "   Facebook: " + $('input[name="web_social_fb"]').val() + "\n";
            detailsText += "   Instagram: " + $('input[name="web_social_ig"]').val() + "\n";
            detailsText += "   GMB: " + $('input[name="web_social_gmb"]').val() + "\n";
            detailsText += "   Other URLs: " + $('input[name="web_social_other"]').val() + "\n\n";

            detailsText += "6. LEGAL PAGES:\n";
            var legalVal = $('input[name="web_legal"]:checked').val();
            detailsText += "   Option Selected: " + legalVal + "\n";
            if (legalVal === 'I have a content') {
                var legalFileInput = $('#web_legal_file')[0];
                if (legalFileInput && legalFileInput.files.length > 0) {
                    detailsText += "   Uploaded Content File: " + legalFileInput.files[0].name + " (uploading...)\n";
                } else {
                    detailsText += "   Uploaded Content File: None selected\n";
                }
            }
            detailsText += "\n";

            detailsText += "7. REFERENCE/COMPETITOR WEBSITES:\n";
            detailsText += "   " + $('textarea[name="web_references"]').val() + "\n";
        } else {
            detailsText += "1. LOGO PREFERENCE:\n";
            var ecoLogoPref = $('input[name="eco_logo"]:checked').val();
            detailsText += "   Option Selected: " + ecoLogoPref + "\n";
            if (ecoLogoPref === 'I have a logo') {
                var fileInput = $('#eco_logo_file')[0];
                if (fileInput && fileInput.files.length > 0) {
                    detailsText += "   Logo File: " + fileInput.files[0].name + " (uploading...)\n\n";
                } else {
                    detailsText += "   Logo File: None selected\n\n";
                }
            } else {
                detailsText += "\n";
            }

            detailsText += "1. CONTENT SETUP PAGES:\n";
            var ecoContent = [];
            $('input[name="eco_content[]"]:checked').each(function() {
                ecoContent.push($(this).val());
            });
            detailsText += "   Pages Selected: " + (ecoContent.length ? ecoContent.join(', ') : 'None') + "\n";
            detailsText += "   Comments: " + $('textarea[name="eco_content_comment"]').val() + "\n\n";

            detailsText += "3. SHIPPING POLICY:\n";
            detailsText += "   Where do you ship: " + $('input[name="eco_ship_where"]').val() + "\n";
            detailsText += "   Shipping charges type: " + $('input[name="eco_ship_charge_type"]').val() + "\n";
            detailsText += "   Expected delivery time (Domestic): " + $('input[name="eco_ship_time_dom_min"]').val() + " to " + $('input[name="eco_ship_time_dom_max"]').val() + " business days\n";
            detailsText += "   Expected delivery time (International): " + $('input[name="eco_ship_time_int_min"]').val() + " to " + $('input[name="eco_ship_time_int_max"]').val() + " days\n";
            detailsText += "   Features:\n";
            detailsText += "     Order tracking link: " + ($('input[name="eco_ship_feature_tracking"]').is(':checked') ? "Yes" : "No") + "\n";
            detailsText += "     COD (Cash on Delivery): " + ($('input[name="eco_ship_feature_cod"]').is(':checked') ? "Yes" : "No") + "\n";
            detailsText += "     Same-day / express delivery: " + ($('input[name="eco_ship_feature_express"]').is(':checked') ? "Yes" : "No") + "\n";
            detailsText += "   Additional notes: " + $('textarea[name="eco_ship_notes"]').val() + "\n\n";

            detailsText += "4. REFUND & RETURN POLICY:\n";
            detailsText += "   Accepts returns: " + $('input[name="eco_return_accept"]').val() + "\n";
            detailsText += "   Return window: " + $('input[name="eco_return_window"]').val() + "\n";
            detailsText += "   Refund method: " + $('input[name="eco_return_refund_method"]').val() + "\n";
            detailsText += "   Return conditions: " + $('input[name="eco_return_conditions"]').val() + "\n";
            detailsText += "   Non-returnable items: " + $('input[name="eco_return_non_returnable"]').val() + "\n";
            detailsText += "   Who pays return shipping: " + $('input[name="eco_return_shipping_payer"]').val() + "\n";
            detailsText += "   Refund processing time: " + $('input[name="eco_return_proc_min"]').val() + " to " + $('input[name="eco_return_proc_max"]').val() + " business days\n\n";

            detailsText += "5. REVIEW / RATING SYSTEM:\n";
            detailsText += "   Selected Option: " + $('input[name="eco_rating"]:checked').val() + "\n\n";

            detailsText += "6. CONTACT INFORMATION TO DISPLAY:\n";
            detailsText += getContactInfoText() + "\n";

            detailsText += "7. SOCIAL MEDIA LINKS:\n";
            detailsText += "   Facebook: " + $('input[name="eco_social_fb"]').val() + "\n";
            detailsText += "   Instagram: " + $('input[name="eco_social_ig"]').val() + "\n";
            detailsText += "   GMB: " + $('input[name="eco_social_gmb"]').val() + "\n";
            detailsText += "   Other URLs: " + $('input[name="eco_social_other"]').val() + "\n\n";

            detailsText += "8. STANDARD LEGAL PAGES:\n";
            var ecoLegal = [];
            $('input[name="eco_legal[]"]:checked').each(function() {
                ecoLegal.push($(this).val());
            });
            detailsText += "   Pages Selected: " + (ecoLegal.length ? ecoLegal.join(', ') : 'None') + "\n\n";

            detailsText += "9. REFERENCE/COMPETITOR WEBSITES:\n";
            detailsText += "   " + $('input[name="eco_references"]').val() + "\n\n";

            detailsText += "10. PRODUCT DETAILS:\n";
            detailsText += "    Product Name: " + $('input[name="eco_prod_name"]').val() + "\n";
            detailsText += "    Category: " + $('select[name="eco_prod_category"]').val() + "\n";
            detailsText += "    Sub-Category: " + $('input[name="eco_prod_subcategory"]').val() + "\n";
            detailsText += "    MRP (₹): " + $('input[name="eco_prod_mrp"]').val() + "\n";
            detailsText += "    Selling Price (₹): " + $('input[name="eco_prod_price"]').val() + "\n";
            detailsText += "    Stock Quantity: " + $('input[name="eco_prod_stock"]').val() + "\n";
            detailsText += "    SKU / Product Code: " + $('input[name="eco_prod_sku"]').val() + "\n";
            detailsText += "    Brand Name: " + $('input[name="eco_prod_brand"]').val() + "\n";
            detailsText += "    Short Description: " + $('textarea[name="eco_prod_short_desc"]').val() + "\n";
            detailsText += "    Full Description: " + $('textarea[name="eco_prod_full_desc"]').val() + "\n";
            detailsText += "    Available Sizes: " + $('input[name="eco_prod_sizes"]').val() + "\n";
            detailsText += "    Available Colours: " + $('input[name="eco_prod_colours"]').val() + "\n";
            detailsText += "    Product Video Link: " + $('input[name="eco_prod_video"]').val() + "\n\n";

            detailsText += "11. COUPONS & DISCOUNTS:\n";
            detailsText += "    Discount Type: " + $('input[name="eco_coupon_type"]').val() + "\n";
            detailsText += "    Sample Code: " + $('input[name="eco_coupon_sample"]').val() + "\n";
            detailsText += "    Applicable On: " + $('input[name="eco_coupon_applicable"]').val() + "\n";
            detailsText += "    Minimum Order Value: " + $('input[name="eco_coupon_min_val"]').val() + "\n\n";
        }

        var formData = new FormData();
        formData.append('firstName', $('#req_firstName').val());
        formData.append('lastName', $('#req_lastName').val());
        formData.append('email', $('#req_email').val());
        formData.append('phone', $('#req_phone').val());
        formData.append('company', $('#req_company').val());
        formData.append('form_type', formType);
        formData.append('services[]', formType);
        formData.append('details', detailsText);
        formData.append('g-recaptcha-response', captchaResponse);
        formData.append('static_human_check', PDM_USE_STATIC_CAPTCHA ? '1' : '');
        formData.append('pdm_captcha_token', $('#requirementsForm input[name="pdm_captcha_token"]').val() || '');
        
        var logoFile = $('#web_logo_file')[0];
        if (logoFile && logoFile.files.length > 0) {
            formData.append('web_logo_file', logoFile.files[0]);
        }
        
        var ecoLogoFile = $('#eco_logo_file')[0];
        if (ecoLogoFile && ecoLogoFile.files.length > 0) {
            formData.append('eco_logo_file', ecoLogoFile.files[0]);
        }

        var legalFile = $('#web_legal_file')[0];
        if (legalFile && legalFile.files.length > 0) {
            formData.append('web_legal_file', legalFile.files[0]);
        }

        var prodImages = $('#eco_prod_images')[0];
        if (prodImages && prodImages.files.length > 0) {
            for (var i = 0; i < prodImages.files.length; i++) {
                formData.append('eco_prod_images[]', prodImages.files[i]);
            }
        }

        var $btn = $('#contactSubmitBtn');
        $btn.prop('disabled', true);

        $.ajax({
            url: '/requirement-submit',
            type: 'POST',
            dataType: 'json',
            cache: false,
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    window.location.href = 'thank_you.php';
                    return;
                }
                alert('Error: ' + (response.error || 'Unable to send message.'));
                $btn.prop('disabled', false);
            },
            error: function(xhr) {
                var msg = 'AJAX error';
                try {
                    var json = JSON.parse(xhr.responseText);
                    msg = json.error || json.exception || xhr.responseText;
                } catch (err) {
                    msg = xhr.responseText || xhr.statusText;
                }
                alert(msg);
                $btn.prop('disabled', false);
            }
        });
    });
});

// ===== OTP VERIFICATION AND DRAFT ACTIONS =====
function sendOtpAndShowModal(phone, email, firstName, forceResend = false) {
    $('#otpPhoneSpan').text(phone);
    $('#otpEmailSpan').text(email);
    $('#otpModal').fadeIn(200);

    if (!forceResend && window.lastOtpSentPhone === phone && window.lastOtpSentEmail === email) {
        // Already sent recently, just show the modal to prevent email spam
        return;
    }
    
    window.lastOtpSentPhone = phone;
    window.lastOtpSentEmail = email;

    $('#btnVerifyOtp').prop('disabled', true).text('Sending OTP...');

    $.ajax({
        url: '/send-otp.php',
        type: 'POST',
        data: {
            phone: phone,
            email: email,
            firstName: firstName
        },
        dataType: 'json',
        success: function(res) {
            $('#btnVerifyOtp').prop('disabled', false).text('Verify & Create Account');
            if (res.success) {
                alert(res.message);
            } else {
                alert('Error sending OTP: ' + (res.error || 'Unknown error'));
            }
        },
        error: function(xhr) {
            $('#btnVerifyOtp').prop('disabled', false).text('Verify & Create Account');
            alert('Error connecting to server to send OTP.');
        }
    });
}

function submitOtpVerification() {
    var phone = document.getElementById('req_phone').value.trim();
    var email = document.getElementById('req_email').value.trim();
    var firstName = document.getElementById('req_firstName').value.trim();
    var lastName = document.getElementById('req_lastName').value.trim();
    var otp = document.getElementById('otp_code_input').value.trim();

    if (!otp) {
        alert('Please enter the OTP code.');
        document.getElementById('otp_code_input').focus();
        return;
    }

    var $btn = $('#btnVerifyOtp');
    $btn.prop('disabled', true).text('Verifying...');

    $.ajax({
        url: '/verify-otp.php',
        type: 'POST',
        data: {
            phone: phone,
            otp: otp,
            email: email,
            firstName: firstName,
            lastName: lastName
        },
        dataType: 'json',
        success: function(res) {
            $btn.prop('disabled', false).text('Verify & Create Account');
            if (res.success) {
                alert(res.message);
                window.pdmPhoneVerified = true;
                $('#otpModal').fadeOut(200);
                $('.pdm-draft-btn').show();
                if (res.draft) {
                    loadDraft(res.draft);
                } else {
                    wizardUpdateUI(2);
                }
            } else {
                alert(res.error || 'Verification failed.');
            }
        },
        error: function(xhr) {
            $btn.prop('disabled', false).text('Verify & Create Account');
            alert('Verification request failed. Please try again.');
        }
    });
}

function resendOtp() {
    var phone = document.getElementById('req_phone').value.trim();
    var email = document.getElementById('req_email').value.trim();
    var firstName = document.getElementById('req_firstName').value.trim();
    sendOtpAndShowModal(phone, email, firstName, true);
}

function closeOtpModal() {
    $('#otpModal').fadeOut(200);
}

window.pdmSavedDraft = <?php echo $draftJson; ?>;

$(document).ready(function() {
    if (window.pdmSavedDraft) {
        loadDraft(window.pdmSavedDraft);
    }
});

function loadDraft(draftData) {
    if (!draftData) return;
    for (var key in draftData) {
        if (!draftData.hasOwnProperty(key)) continue;
        var val = draftData[key];
        var $el = $('[name="' + key + '"]');
        if ($el.length === 0) {
            $el = $('[name="' + key + '[]"]');
        }
        if ($el.length > 0) {
            if ($el.is(':radio')) {
                $el.filter('[value="' + val + '"]').prop('checked', true).trigger('change');
            } else if ($el.is(':checkbox')) {
                if (Array.isArray(val)) {
                    val.forEach(function(v) {
                        $el.filter('[value="' + v + '"]').prop('checked', true).trigger('change');
                    });
                } else if (typeof val === 'string') {
                    var vals = val.split(', ');
                    vals.forEach(function(v) {
                        $el.filter('[value="' + v + '"]').prop('checked', true).trigger('change');
                    });
                } else {
                    $el.prop('checked', !!val).trigger('change');
                }
            } else {
                $el.val(val).trigger('change');
            }
        }
    }

    // Update dependent UI elements
    var formType = draftData['form_type'] || '';
    if (formType.includes('Already Have a Website')) {
        toggleFormTypeSelection('website');
        selectWebsiteSub('have', true);
    } else if (formType.includes('Need a New Website')) {
        toggleFormTypeSelection('website');
        selectWebsiteSub('new', true);
    } else if (formType.includes('E-Commerce Requirement')) {
        toggleFormTypeSelection('ecommerce');
    }

    if (draftData['web_logo']) {
        toggleLogoUpload(draftData['web_logo']);
    }
    if (draftData['eco_logo']) {
        toggleEcoLogoUpload(draftData['eco_logo']);
    }
    if (draftData['eco_ship_enable']) {
        toggleEcoShippingPolicy(true);
    }
    if (draftData['eco_refund_enable']) {
        toggleEcoRefundPolicy(true);
    }

    $('.cib-toggle').each(function() {
        var $panel = $(this).closest('.contact-info-block').find('.cib-panel');
        if ($(this).is(':checked')) {
            $panel.show();
        } else {
            $panel.hide();
        }
    });

    $('.std-legal-card').each(function() {
        if ($(this).find('.slc-check').prop('checked')) {
            $(this).addClass('slc-selected');
        } else {
            $(this).removeClass('slc-selected');
        }
    });

    // Update Option Cards visual state
    $('.option-card').each(function() {
        if ($(this).find('input').is(':checked')) {
            $(this).addClass('selected');
        } else {
            $(this).removeClass('selected');
        }
    });

    // Update Pills visual state
    $('.pill-group').each(function() {
        var $hiddenInput = $(this).find('input[type="hidden"]');
        var val = $hiddenInput.val();
        if (val) {
            var vals = val.split(', ');
            $(this).find('.pill-item').removeClass('selected');
            $(this).find('.pill-item').each(function() {
                if (vals.includes($(this).attr('data-value'))) {
                    $(this).addClass('selected');
                }
            });
        }
    });

    var savedStep = parseInt(draftData['current_draft_step'] || 1);
    if (savedStep > 1) {
        wizardUpdateUI(savedStep);
    }
}

function saveDraft() {
    var $btn = $('.pdm-draft-btn');
    var originalHtml = $btn.html();
    $btn.prop('disabled', true).text('Saving Draft...');

    var formData = $('#requirementsForm').serialize() + '&current_draft_step=' + (window.pdmCurrentStep || 1);

    $.ajax({
        url: '/save-draft.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(res) {
            $btn.prop('disabled', false).html(originalHtml);
            if (res.success) {
                alert(res.message);
            } else {
                alert('Error saving draft: ' + (res.error || 'Unknown error'));
            }
        },
        error: function(xhr) {
            $btn.prop('disabled', false).html(originalHtml);
            alert('Failed to save draft. Server error.');
        }
    });
}
</script>
<?php if (pdm_recaptcha_enabled()): ?>
<script src="https://www.google.com/recaptcha/api.js?onload=initContactRecaptcha&render=explicit" async defer></script>
<?php endif; ?>

</html>
