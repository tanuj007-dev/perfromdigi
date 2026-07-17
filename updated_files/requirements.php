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
    body, html {
        background-color: #f8fafc;
        font-family: 'Inter', sans-serif;
        color: #333;
        margin: 0 !important;
        padding: 0 !important;
        background: linear-gradient(135deg, #f5f8fc 0%, #fdf9f5 50%, #f5f7fc 100%);
        min-height: 100vh;
    }
    
    #smooth-wrapper, #smooth-content {
        margin-bottom: 0 !important;
        padding-bottom: 0 !important;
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
        var val = $(this).attr('data-value');
        $grid.find('input[type="hidden"]').val(val);
        
        if ($grid.find('input[name="eco_ship_charge_type"]').length > 0) {
            if (val !== 'Free shipping') {
                $('#eco_ship_charge_text_container').slideDown(300);
            } else {
                $('#eco_ship_charge_text_container').slideUp(300);
            }
        }
    });

    // Order tracking link toggle
    $(document).on('change', 'input[name="eco_ship_feature_tracking"]', function() {
        if ($(this).is(':checked')) {
            $('#eco_ship_tracking_link_container').slideDown(300);
        } else {
            $('#eco_ship_tracking_link_container').slideUp(300);
        }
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
