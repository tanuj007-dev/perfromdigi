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
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
    .two-col-grid-pill {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
        align-items: start !important;
    }
    .two-col-grid-pill .pill-option {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }
    .two-col-grid-pill .pill-item {
        width: 100%;
        min-height: 48px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        text-align: left;
        white-space: normal;
        line-height: 1.4;
        border-radius: 12px;
    }
    .two-col-grid-pill .pill-detail-field {
        width: 100%;
    }
    .two-col-grid-pill .pill-detail-input {
        width: 100% !important;
        height: 38px !important;
        font-size: 13px !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        border-color: #ff8500 !important;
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
    .charge-card .cc-detail-field {
        width: 100%;
    }
    .charge-card .charge-detail-input {
        width: 100% !important;
        border-color: #ff8500 !important;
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
        position: absolute;
    }
    .pdm-switch input:focus + .pdm-slider {
        box-shadow: 0 0 0 3px rgba(255,133,0,0.2);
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
        padding: 30px 28px;
        border-radius: 16px;
        width: 92%;
        max-width: 440px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        position: relative;
        text-align: center;
        animation: modalScaleIn 0.3s ease;
        box-sizing: border-box;
    }
    #otpSentMessage {
        text-align: left;
        max-width: 100%;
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

    /* ===== THEME UPGRADE (visual only) ===== */
    :root {
      --req-navy: #053c7d;
      --req-orange: #ff8500;
      --req-ink: #1f2937;
      --req-muted: #6b7280;
      --req-line: #e5e7eb;
      --req-soft: #f8fafc;
    }
    body, html {
      font-family: 'Plus Jakarta Sans', sans-serif !important;
      background: #f4f5f7 !important;
      color: var(--req-ink);
    }
    html body .digital-foot-printsec.are-you-looking,
    .digital-foot-printsec.are-you-looking {
      background: #f4f5f7 !important;
      padding: 36px 0 64px !important;
    }
    .digital-foot-printsec .svglines { opacity: 0.18; pointer-events: none; }
    .form-wrapper { padding: 0 8px; }
    .custom-form-container {
      max-width: 980px !important;
      margin: 12px auto 28px !important;
      padding: 28px 28px 24px !important;
      border-radius: 22px !important;
      border: 1px solid rgba(17,24,39,0.06) !important;
      border-top: none !important;
      box-shadow: 0 18px 50px rgba(15, 23, 42, 0.07) !important;
      background: #fff !important;
      overflow: visible !important;
    }
    .req-form-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 8px;
      padding-bottom: 16px;
      border-bottom: 1px solid var(--req-line);
    }
    .req-form-header h2 {
      margin: 0 !important;
      color: var(--req-ink) !important;
      font-weight: 800 !important;
      font-size: 1.45rem !important;
      letter-spacing: -0.02em;
      text-align: left !important;
    }
    .req-form-header p {
      margin: 4px 0 0 !important;
      color: var(--req-muted) !important;
      font-size: 0.88rem !important;
      text-align: left !important;
    }
    .req-form-badge {
      flex-shrink: 0;
      background: rgba(255,133,0,0.1);
      color: #c96400;
      border: 1px solid rgba(255,133,0,0.22);
      border-radius: 999px;
      padding: 7px 12px;
      font-size: 0.72rem;
      font-weight: 800;
      letter-spacing: 0.04em;
      text-transform: uppercase;
      white-space: nowrap;
    }
    .wizard-progress-wrap {
      margin: 20px 0 26px !important;
      padding: 6px 4px 2px;
    }
    .wizard-steps-track {
      max-width: 640px;
      margin: 0 auto;
    }
    .wizard-step-circle {
      width: 40px !important;
      height: 40px !important;
      background: #fff !important;
      color: #9ca3af !important;
      border: 2px solid #d1d5db !important;
      box-shadow: none !important;
      font-size: 14px !important;
      transform: none !important;
    }
    .wizard-step-circle.is-active {
      background: var(--req-orange) !important;
      color: #fff !important;
      border-color: var(--req-orange) !important;
      box-shadow: 0 0 0 5px rgba(255,133,0,0.14) !important;
      transform: none !important;
    }
    .wizard-step-circle.is-done {
      background: var(--req-orange) !important;
      color: #fff !important;
      border-color: var(--req-orange) !important;
    }
    .wizard-step-circle.is-done::after {
      content: "\2713";
      font-size: 15px;
      font-weight: 800;
    }
    .wizard-step-label {
      font-size: 11px !important;
      font-weight: 700 !important;
      color: #9ca3af !important;
      margin-top: 8px !important;
    }
    .wizard-step-item.is-active .wizard-step-label,
    .wizard-step-item.is-done .wizard-step-label {
      color: var(--req-orange) !important;
    }
    .wizard-step-item.is-clickable {
      cursor: pointer;
    }
    .wizard-step-item.is-clickable:hover .wizard-step-circle {
      transform: scale(1.06) !important;
      box-shadow: 0 0 0 5px rgba(255,133,0,0.16) !important;
    }
    .wizard-step-item:not(.is-clickable) {
      cursor: default;
    }
    .wizard-connector {
      height: 2px !important;
      background: #e5e7eb !important;
      margin-bottom: 28px !important;
      min-width: 28px !important;
      max-width: 90px !important;
    }
    .wizard-connector.filled {
      background: var(--req-orange) !important;
    }
    .step-section-title {
      font-size: 1.15rem !important;
      color: var(--req-ink) !important;
      font-weight: 800 !important;
      letter-spacing: -0.01em;
    }
    .step-section-sub {
      color: var(--req-muted) !important;
      font-size: 0.88rem !important;
      margin-bottom: 18px !important;
    }
    .zmxncvo {
      font-size: 0.82rem !important;
      font-weight: 700 !important;
      color: #4b5563 !important;
      margin-bottom: 6px !important;
      margin-top: 4px !important;
    }
    .kjhdsf, .kigdfkjh, .oiuwqer, .custom-file-upload-box {
      border: 1.5px solid #d1d5db !important;
      border-radius: 12px !important;
      height: 46px;
      box-shadow: none !important;
      background: #fff !important;
    }
    .oiuwqer {
      height: auto !important;
      min-height: 88px;
      border-radius: 12px !important;
    }
    .kjhdsf:focus, .kigdfkjh:focus, .oiuwqer:focus, .custom-file-upload-box:focus-within {
      border-color: var(--req-orange) !important;
      box-shadow: 0 0 0 4px rgba(255,133,0,0.12) !important;
      background: #fffdf8 !important;
    }
    .upload-btn {
      background: var(--req-navy) !important;
      border-radius: 10px !important;
    }
    .option-card, .hero-selector-card, .web-sit-card, .charge-card, .std-legal-card {
      border-radius: 14px !important;
      border-width: 1.5px !important;
    }
    .option-card {
      border-color: #e5e7eb !important;
      background: #fff !important;
    }
    .option-card.selected,
    .hero-selector-card.selected,
    .web-sit-card.selected,
    .charge-card.selected,
    .std-legal-card.slc-selected {
      border-color: var(--req-orange) !important;
      background: rgba(255,133,0,0.05) !important;
      box-shadow: 0 8px 20px rgba(255,133,0,0.08) !important;
    }
    .pill-item {
      background: #fff !important;
      border: 1.5px solid #e5e7eb !important;
      border-radius: 12px !important;
      color: #4b5563 !important;
    }
    .pill-item.selected {
      background: rgba(255,133,0,0.08) !important;
      border-color: var(--req-orange) !important;
      color: var(--req-orange) !important;
    }
    .wizard-nav {
      border-top: 1px solid var(--req-line) !important;
      margin-top: 22px !important;
      padding-top: 16px !important;
    }
    .btn-nav-prev {
      background: #fff !important;
      border: 1.5px solid #e5e7eb !important;
      color: #4b5563 !important;
      border-radius: 12px !important;
      padding: 11px 20px !important;
    }
    .btn-nav-next {
      background: var(--req-orange) !important;
      border-radius: 12px !important;
      box-shadow: 0 8px 18px rgba(255,133,0,0.28) !important;
      padding: 11px 22px !important;
    }
    .btn-nav-submit {
      background: var(--req-navy) !important;
      border-radius: 12px !important;
      box-shadow: 0 8px 18px rgba(5,60,125,0.22) !important;
      padding: 11px 22px !important;
    }
    .btn-save-draft {
      border-radius: 12px !important;
      border-width: 1.5px !important;
      padding: 10px 16px !important;
    }
    .pdm-doc-tab-btn {
      border-radius: 12px !important;
    }
    .otp-modal-content {
      border-radius: 18px !important;
      box-shadow: 0 24px 60px rgba(15,23,42,0.18) !important;
    }
    @media (max-width: 700px) {
      .custom-form-container { padding: 20px 16px !important; border-radius: 18px !important; }
      .req-form-header { flex-direction: column; align-items: flex-start; }
      .wizard-connector { min-width: 14px !important; max-width: 36px !important; }
    }
  </style>
  <?php if (pdm_recaptcha_enabled()): ?>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <?php endif; ?>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body, p, h1, h2, h3, h4, h5, h6, a, span, div, li, ul, input, button, select, textarea, label {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
</head>

<body>
  <!-- OTP Verification Modal -->
  <div id="otpModal" class="otp-modal" style="display: none;">
    <div class="otp-modal-content">
      <span class="otp-close" onclick="closeOtpModal()">&times;</span>
      <h3 style="color: #053c7d; font-weight: 800; margin-bottom: 15px;"><i class="fas fa-key" style="color: #ff8500;"></i> Phone Verification</h3>
      <p id="otpSentMessage" style="font-size: 14px; margin-bottom: 20px; line-height: 1.6; word-break: break-word; overflow-wrap: anywhere;">
        We've sent a 6-digit OTP code via SMS to your mobile number
        <strong id="otpPhoneSpan" style="color: #053c7d; display: inline-block;"></strong>.
      </p>
      <div id="otpDebugBox" style="display:none; margin:-6px 0 16px; padding:10px 12px; border-radius:10px; background:#fff7ed; border:1px dashed #ff8500; font-size:13px; color:#9a3412; text-align:left;">
        <strong>Test OTP:</strong> <span id="otpDebugCode" style="font-size:18px; letter-spacing:3px; font-weight:800;"></span>
        <div style="font-size:11.5px; margin-top:4px; color:#b45309;">SMS gateway not configured — use this code (also check email).</div>
      </div>
      <div class="mb-4">
        <input type="text" id="otp_code_input" class="kigdfkjh text-center" maxlength="6" placeholder="Enter OTP" inputmode="numeric" autocomplete="one-time-code" style="font-size: 22px; letter-spacing: 6px; height: 55px; font-weight: bold; border-radius: 12px; border: 2px solid #ff8500; width: 80%;">
      </div>
      <div style="display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
        <button type="button" class="btn-nav-prev" style="padding: 10px 25px;" onclick="closeOtpModal()">Cancel</button>
        <button type="button" class="btn-nav-submit" id="btnVerifyOtp" style="padding: 10px 25px;" onclick="submitOtpVerification()">Verify & Create Account</button>
      </div>
      <div class="mt-4" style="font-size: 13px;">
        Didn't receive the SMS? <a href="javascript:void(0)" onclick="resendOtp()" style="color: #ff8500; font-weight: 700; text-decoration: none;">Resend OTP</a>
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
                <div class="req-form-header">
                  <div>
                    <h2>Project Requirements</h2>
                    <p>Complete each step below — our team will get back to you shortly.</p>
                  </div>
                  <div class="req-form-badge">4-step form</div>
                </div>

                 <!-- ===== STEP PROGRESS ===== -->
                 <div class="wizard-progress-wrap">
                   <div class="wizard-steps-track">
                     <div class="wizard-step-item is-active is-clickable" id="wizItem1" data-step="1" role="button" tabindex="0" title="Go to Contact Info">
                       <div class="wizard-step-circle is-active" id="wizCircle1"><span>1</span></div>
                       <div class="wizard-step-label">Contact Info</div>
                     </div>
                     <div class="wizard-connector" id="wizConn1"></div>
                     <div class="wizard-step-item" id="wizItem2" data-step="2" role="button" tabindex="0" title="Go to Requirement">
                       <div class="wizard-step-circle" id="wizCircle2"><span>2</span></div>
                       <div class="wizard-step-label">Requirement</div>
                     </div>
                     <div class="wizard-connector" id="wizConn2"></div>
                     <div class="wizard-step-item" id="wizItem3" data-step="3" role="button" tabindex="0" title="Go to Specifications">
                       <div class="wizard-step-circle" id="wizCircle3"><span>3</span></div>
                       <div class="wizard-step-label">Specifications</div>
                     </div>
                     <div class="wizard-connector" id="wizConn3"></div>
                     <div class="wizard-step-item" id="wizItem4" data-step="4" role="button" tabindex="0" title="Go to Submit">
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
                        <p style="font-size: 13px; color: #666; margin: 4px 0 14px;">Upload your product list in Excel/CSV instead of filling each field manually.</p>

                        <div class="mb-3" style="background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: 18px 18px 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
                          <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px;">
                            <div>
                              <div style="font-size: 14px; font-weight: 700; color: #053c7d; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-file-excel" style="color: #217346;"></i> Upload product Excel / CSV
                              </div>
                              <div style="font-size: 12px; color: #777; margin-top: 4px;">Accepted: .xlsx, .xls, .csv · Include one product per row</div>
                            </div>
                            <a href="product_details_format.csv" download="product_details_format.csv" style="display: inline-flex; align-items: center; gap: 6px; background: rgba(5,60,125,0.06); color: #053c7d; border: 1px solid #053c7d; border-radius: 20px; padding: 8px 14px; font-size: 12.5px; font-weight: 700; text-decoration: none; white-space: nowrap;">
                              <i class="fas fa-download"></i> Download template
                            </a>
                          </div>

                          <div id="ecoProdExcelDropzone" style="border: 2px dashed #053c7d; border-radius: 12px; padding: 22px 16px; text-align: center; background: #f8fafc; cursor: pointer; transition: all 0.2s;" onclick="document.getElementById('eco_prod_excel').click()">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 26px; color: #053c7d; margin-bottom: 8px;"></i>
                            <div style="font-size: 13.5px; font-weight: 600; color: #333;">Drag & drop Excel file here, or click to browse</div>
                            <div style="font-size: 11px; color: #777; margin-top: 4px;">Columns: Product Name, Category, Sub-Category, MRP, Selling Price, Stock, SKU, Brand, Short Description, Full Description</div>
                            <input type="file" name="eco_prod_excel" id="eco_prod_excel" style="display: none;" accept=".csv,.xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv" onchange="handleProductExcelUpload(this)">
                          </div>
                          <div id="ecoProdExcelInfo" style="display: none; margin-top: 12px; padding: 10px 14px; background: rgba(33,115,70,0.08); border: 1px solid rgba(33,115,70,0.25); border-radius: 10px; font-size: 13px; color: #1f5c3a; text-align: left;">
                            <i class="fas fa-check-circle" style="margin-right: 6px;"></i>
                            <strong id="ecoProdExcelName"></strong>
                            <span id="ecoProdExcelSize" style="color: #567; margin-left: 6px;"></span>
                            <button type="button" onclick="clearProductExcelUpload()" style="float: right; border: none; background: transparent; color: #c0392b; font-weight: 700; cursor: pointer; font-size: 12px;">Remove</button>
                          </div>
                          <input type="hidden" name="eco_prod_excel_name" id="eco_prod_excel_name" value="">
                        </div>

                        <!-- Product Images Drive Link (optional) -->
                        <div class="mb-3">
                          <label class="zmxncvo" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 6px; margin-top: 0; display: block;">Product images drive link <span class="text-muted" style="text-transform: none; font-weight: normal; font-size: 11px;">(optional)</span></label>
                          <div id="ecoProdImageLinksList" class="multi-link-list">
                            <div class="multi-link-row" style="display:flex; gap:8px; align-items:center; margin-bottom:8px;">
                              <input type="text" name="eco_prod_image_links[]" class="kjhdsf" placeholder="https://drive.google.com/..." style="border-radius: 10px; height: 44px; padding: 10px 15px; font-size: 14px; flex:1;">
                              <button type="button" class="btn-nav-prev" style="padding:8px 12px; height:44px;" onclick="removeMultiLinkRow(this)" title="Remove" disabled>&times;</button>
                            </div>
                          </div>
                          <button type="button" onclick="addMultiLinkRow('ecoProdImageLinksList', 'eco_prod_image_links[]', 'https://drive.google.com/...')" style="background:transparent; border:1.5px dashed #053c7d; color:#053c7d; border-radius:20px; padding:7px 14px; font-size:12.5px; font-weight:700; cursor:pointer;">
                            <i class="fas fa-plus"></i> Add more drive link
                          </button>
                          <div style="font-size: 11px; color: #888; margin-top: 6px; padding-left: 2px;">Paste Google Drive / Dropbox folder or image links</div>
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

                          <div class="custom-file-upload-wrapper mb-2">
                            <input type="file" name="web_legal_file_disclaimer" id="web_legal_file_disclaimer" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'web_legal_text_disclaimer')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_legal_file_disclaimer').click()">
                              <span id="web_legal_text_disclaimer" class="upload-placeholder-text">Upload your Disclaimer file</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>

                          <div class="custom-file-upload-wrapper mb-2">
                            <input type="file" name="web_legal_file_shipping" id="web_legal_file_shipping" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'web_legal_text_shipping')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_legal_file_shipping').click()">
                              <span id="web_legal_text_shipping" class="upload-placeholder-text">Upload your Shipping Policy file</span>
                              <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                            </div>
                          </div>

                          <div class="custom-file-upload-wrapper">
                            <input type="file" name="web_legal_file_refund" id="web_legal_file_refund" style="display: none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'web_legal_text_refund')">
                            <div class="custom-file-upload-box" onclick="document.getElementById('web_legal_file_refund').click()">
                              <span id="web_legal_text_refund" class="upload-placeholder-text">Upload your Refund Policy file</span>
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
                        <div id="webReferencesList" class="multi-link-list">
                          <div class="multi-link-row" style="display:flex; gap:8px; align-items:center; margin-bottom:8px;">
                            <input type="text" name="web_references[]" class="kjhdsf" placeholder="https://competitor-website.com" style="flex:1;">
                            <button type="button" class="btn-nav-prev" style="padding:8px 12px; height:50px;" onclick="removeMultiLinkRow(this)" title="Remove" disabled>&times;</button>
                          </div>
                        </div>
                        <button type="button" onclick="addMultiLinkRow('webReferencesList', 'web_references[]', 'https://competitor-website.com')" style="background:transparent; border:1.5px dashed #053c7d; color:#053c7d; border-radius:20px; padding:7px 14px; font-size:12.5px; font-weight:700; cursor:pointer;">
                          <i class="fas fa-plus"></i> Add more competitor link
                        </button>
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
                        <input type="text" name="eco_social_gmb" class="kjhdsf mb-2" placeholder="Google My Business URL">
                        <input type="text" name="eco_social_other" class="kjhdsf mb-2" placeholder="Other URLs">
                      </div>

                      <!-- 9. Standard Legal Pages -->
                      <div class="mb-4">
                        <!-- Header -->
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">
                          <i class="fas fa-file-alt" style="font-size:15px; color:#053c7d;"></i>
                          <span style="font-size:1rem; font-weight:700; color:#053c7d;">Standard legal pages</span>
                        </div>
                        <p style="font-size:12.5px; color:#777; margin:0 0 14px 25px; line-height:1.5;">Select the legal pages you want included. You can also upload/update your own files for each page.</p>

                        <!-- Privacy Policy -->
                        <div class="std-legal-card" data-legal-key="privacy" style="border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <div class="slc-toggle-area" style="display:flex; align-items:flex-start; gap:14px; cursor:pointer;">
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
                          </div>
                          <div class="slc-upload-area" style="display:none; margin-top:12px; padding-top:12px; border-top:1px dashed #e5e7eb;" onclick="event.stopPropagation();">
                            <div class="custom-file-upload-wrapper">
                              <input type="file" name="eco_legal_file_privacy" id="eco_legal_file_privacy" style="display:none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'eco_legal_text_privacy')">
                              <div class="custom-file-upload-box" onclick="document.getElementById('eco_legal_file_privacy').click()">
                                <span id="eco_legal_text_privacy" class="upload-placeholder-text">Upload / update Privacy Policy file</span>
                                <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="std-legal-card" data-legal-key="terms" style="border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <div class="slc-toggle-area" style="display:flex; align-items:flex-start; gap:14px; cursor:pointer;">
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
                          </div>
                          <div class="slc-upload-area" style="display:none; margin-top:12px; padding-top:12px; border-top:1px dashed #e5e7eb;" onclick="event.stopPropagation();">
                            <div class="custom-file-upload-wrapper">
                              <input type="file" name="eco_legal_file_terms" id="eco_legal_file_terms" style="display:none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'eco_legal_text_terms')">
                              <div class="custom-file-upload-box" onclick="document.getElementById('eco_legal_file_terms').click()">
                                <span id="eco_legal_text_terms" class="upload-placeholder-text">Upload / update Terms &amp; Conditions file</span>
                                <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Disclaimer -->
                        <div class="std-legal-card" data-legal-key="disclaimer" style="border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <div class="slc-toggle-area" style="display:flex; align-items:flex-start; gap:14px; cursor:pointer;">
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
                          </div>
                          <div class="slc-upload-area" style="display:none; margin-top:12px; padding-top:12px; border-top:1px dashed #e5e7eb;" onclick="event.stopPropagation();">
                            <div class="custom-file-upload-wrapper">
                              <input type="file" name="eco_legal_file_disclaimer" id="eco_legal_file_disclaimer" style="display:none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'eco_legal_text_disclaimer')">
                              <div class="custom-file-upload-box" onclick="document.getElementById('eco_legal_file_disclaimer').click()">
                                <span id="eco_legal_text_disclaimer" class="upload-placeholder-text">Upload / update Disclaimer file</span>
                                <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Shipping Policy -->
                        <div class="std-legal-card" data-legal-key="shipping" style="border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:10px; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <div class="slc-toggle-area" style="display:flex; align-items:flex-start; gap:14px; cursor:pointer;">
                            <span class="slc-box" style="width:20px; height:20px; border:2px solid #d1d5db; border-radius:5px; flex-shrink:0; margin-top:2px; display:flex; align-items:center; justify-content:center; transition:all 0.18s ease; background:#fff;">
                              <i class="fas fa-check" style="font-size:11px; color:#fff; display:none;"></i>
                            </span>
                            <input type="checkbox" name="eco_legal[]" value="Shipping Policy" class="slc-check" style="position:absolute; opacity:0; width:0; height:0;">
                            <div style="display:flex; gap:12px; align-items:flex-start; flex:1;">
                              <i class="fas fa-shipping-fast" style="font-size:16px; color:#053c7d; margin-top:2px; flex-shrink:0;"></i>
                              <div>
                                <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:3px;">Shipping policy</div>
                                <div style="font-size:12px; color:#6b7280; line-height:1.5;">Covers delivery timelines, shipping charges, regions served, and order tracking information for customers.</div>
                              </div>
                            </div>
                          </div>
                          <div class="slc-upload-area" style="display:none; margin-top:12px; padding-top:12px; border-top:1px dashed #e5e7eb;" onclick="event.stopPropagation();">
                            <div class="custom-file-upload-wrapper">
                              <input type="file" name="eco_legal_file_shipping" id="eco_legal_file_shipping" style="display:none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'eco_legal_text_shipping')">
                              <div class="custom-file-upload-box" onclick="document.getElementById('eco_legal_file_shipping').click()">
                                <span id="eco_legal_text_shipping" class="upload-placeholder-text">Upload / update Shipping Policy file</span>
                                <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Refund Policy -->
                        <div class="std-legal-card" data-legal-key="refund" style="border:2px solid #e5e7eb; border-radius:12px; padding:16px 18px; margin-bottom:0; background:#fafafa; transition:all 0.22s ease; position:relative; user-select:none;">
                          <div class="slc-toggle-area" style="display:flex; align-items:flex-start; gap:14px; cursor:pointer;">
                            <span class="slc-box" style="width:20px; height:20px; border:2px solid #d1d5db; border-radius:5px; flex-shrink:0; margin-top:2px; display:flex; align-items:center; justify-content:center; transition:all 0.18s ease; background:#fff;">
                              <i class="fas fa-check" style="font-size:11px; color:#fff; display:none;"></i>
                            </span>
                            <input type="checkbox" name="eco_legal[]" value="Refund Policy" class="slc-check" style="position:absolute; opacity:0; width:0; height:0;">
                            <div style="display:flex; gap:12px; align-items:flex-start; flex:1;">
                              <i class="fas fa-undo" style="font-size:16px; color:#053c7d; margin-top:2px; flex-shrink:0;"></i>
                              <div>
                                <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:3px;">Refund policy</div>
                                <div style="font-size:12px; color:#6b7280; line-height:1.5;">Explains return eligibility, refund timelines, exchange rules, and how customers can request a refund.</div>
                              </div>
                            </div>
                          </div>
                          <div class="slc-upload-area" style="display:none; margin-top:12px; padding-top:12px; border-top:1px dashed #e5e7eb;" onclick="event.stopPropagation();">
                            <div class="custom-file-upload-wrapper">
                              <input type="file" name="eco_legal_file_refund" id="eco_legal_file_refund" style="display:none;" accept=".pdf,.doc,.docx,.zip,.txt,.rtf" onchange="updateFileName(this, 'eco_legal_text_refund')">
                              <div class="custom-file-upload-box" onclick="document.getElementById('eco_legal_file_refund').click()">
                                <span id="eco_legal_text_refund" class="upload-placeholder-text">Upload / update Refund Policy file</span>
                                <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload File</button>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Footer note -->
                        <div style="display:flex; align-items:center; gap:8px; background:#f0f4ff; border-radius:10px; padding:10px 14px; margin-top:14px;">
                          <i class="fas fa-info-circle" style="color:#1a73e8; font-size:13px; flex-shrink:0;"></i>
                          <span style="font-size:11.5px; color:#555; line-height:1.5;">Select a page to include it. If you already have the document, upload/update the file on that tab (PDF, Word, TXT, or ZIP).</span>
                        </div>
                      </div>

                      <!-- 10. Reference / Competitor Websites -->
                      <div class="mb-4">
                        <label class="zmxncvo">10. Reference / Competitor Websites</label>
                        <div id="ecoReferencesList" class="multi-link-list">
                          <div class="multi-link-row" style="display:flex; gap:8px; align-items:center; margin-bottom:8px;">
                            <input type="text" name="eco_references[]" class="kjhdsf" placeholder="https://competitor-website.com" style="flex:1;">
                            <button type="button" class="btn-nav-prev" style="padding:8px 12px; height:50px;" onclick="removeMultiLinkRow(this)" title="Remove" disabled>&times;</button>
                          </div>
                        </div>
                        <button type="button" onclick="addMultiLinkRow('ecoReferencesList', 'eco_references[]', 'https://competitor-website.com')" style="background:transparent; border:1.5px dashed #053c7d; color:#053c7d; border-radius:20px; padding:7px 14px; font-size:12.5px; font-weight:700; cursor:pointer;">
                          <i class="fas fa-plus"></i> Add more competitor link
                        </button>
                      </div>

                      <!-- 11. Coupon Code or Discount -->
                      <div class="mb-4">
                        <label class="zmxncvo">11. Coupon Code / Discount</label>

                        <div id="ecoCouponDetailsContainer" class="mt-2">
                          
                          <div class="mb-3">
                            <label class="zmxncvo" style="font-size: 0.85rem; margin-top:0;">Discount Type</label>
                            <div class="pill-group multi-select two-col-grid-pill" data-name="eco_coupon_type" data-detail-flow="1">
                              <div class="pill-option" data-value="Flat Amount (₹)" data-needs-detail="1">
                                <div class="pill-item">Flat Amount (₹)</div>
                                <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
                                  <input type="text" class="kjhdsf pill-detail-input" name="eco_coupon_flat_value" placeholder="Enter flat discount amount (e.g. ₹100)" inputmode="decimal">
                                </div>
                              </div>
                              <div class="pill-option" data-value="Percentage (%)" data-needs-detail="1">
                                <div class="pill-item">Percentage (%)</div>
                                <div class="pill-detail-field" style="display: none;" onclick="event.stopPropagation();">
                                  <input type="text" class="kjhdsf pill-detail-input" name="eco_coupon_percent_value" placeholder="Enter percentage (e.g. 10%)" inputmode="decimal">
                                </div>
                              </div>
                              <div class="pill-option" data-value="Free Shipping" data-needs-detail="0">
                                <div class="pill-item">Free Shipping</div>
                              </div>
                              <div class="pill-option" data-value="Buy 1 Get 1" data-needs-detail="0">
                                <div class="pill-item">Buy 1 Get 1</div>
                              </div>
                              <input type="hidden" name="eco_coupon_type" value="">
                              <input type="hidden" name="eco_coupon_type_details" value="">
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

                      <!-- 12. Payment Gateway & Shipping Documents -->
                      <div class="mb-4">
                        <label class="zmxncvo">12. Payment Gateway &amp; Shipping Documents</label>
                        <p style="font-size: 12.5px; color: #777; margin: 2px 0 12px;">Upload related documents for payment gateway and shipping setup.</p>

                        <div class="pdm-doc-tabs">
                          <div class="pdm-doc-tab-nav" style="display:flex; gap:8px; margin-bottom:12px; flex-wrap:wrap;">
                            <button type="button" class="pdm-doc-tab-btn active" data-tab="payment" onclick="switchEcoDocTab('payment')" style="border:2px solid #ff8500; background:rgba(255,133,0,0.08); color:#ff8500; border-radius:22px; padding:9px 16px; font-size:13px; font-weight:700; cursor:pointer;">
                              <i class="fas fa-credit-card"></i> Payment Gateway
                            </button>
                            <button type="button" class="pdm-doc-tab-btn" data-tab="shipping" onclick="switchEcoDocTab('shipping')" style="border:2px solid #e5e7eb; background:#fff; color:#053c7d; border-radius:22px; padding:9px 16px; font-size:13px; font-weight:700; cursor:pointer;">
                              <i class="fas fa-shipping-fast"></i> Shipping
                            </button>
                          </div>

                          <!-- Tab 1: Payment Gateway -->
                          <div id="ecoDocTabPayment" class="pdm-doc-tab-panel" style="background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:16px;">
                            <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:4px;">Payment gateway files</div>
                            <div style="font-size:12px; color:#777; margin-bottom:12px;">Upload KYC, merchant account docs, gateway screenshots, API keys note, or any payment-related files.</div>
                            <div class="custom-file-upload-wrapper mb-2">
                              <input type="file" name="eco_payment_gateway_files[]" id="eco_payment_gateway_files" style="display:none;" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.png,.jpg,.jpeg,.zip,.txt,.rtf" onchange="handleMultiDocUpload(this, 'ecoPaymentGatewayFilesList')">
                              <div class="custom-file-upload-box" onclick="document.getElementById('eco_payment_gateway_files').click()">
                                <span id="eco_payment_gateway_text" class="upload-placeholder-text">Upload payment gateway files</span>
                                <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload Files</button>
                              </div>
                            </div>
                            <div id="ecoPaymentGatewayFilesList" style="font-size:12.5px; color:#444;"></div>
                            <small class="text-muted" style="font-size:11.5px;">You can select multiple files. Supported: PDF, Word, Excel, images, ZIP.</small>
                          </div>

                          <!-- Tab 2: Shipping -->
                          <div id="ecoDocTabShipping" class="pdm-doc-tab-panel" style="display:none; background:#fff; border:1px solid #e5e7eb; border-radius:14px; padding:16px;">
                            <div style="font-size:14px; font-weight:700; color:#053c7d; margin-bottom:4px;">Shipping files</div>
                            <div style="font-size:12px; color:#777; margin-bottom:12px;">Upload courier rate cards, shipping partner docs, warehouse details, or any shipping-related files.</div>
                            <div class="custom-file-upload-wrapper mb-2">
                              <input type="file" name="eco_shipping_docs_files[]" id="eco_shipping_docs_files" style="display:none;" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.png,.jpg,.jpeg,.zip,.txt,.rtf" onchange="handleMultiDocUpload(this, 'ecoShippingDocsFilesList')">
                              <div class="custom-file-upload-box" onclick="document.getElementById('eco_shipping_docs_files').click()">
                                <span id="eco_shipping_docs_text" class="upload-placeholder-text">Upload shipping files</span>
                                <button type="button" class="upload-btn"><i class="fas fa-upload"></i> Upload Files</button>
                              </div>
                            </div>
                            <div id="ecoShippingDocsFilesList" style="font-size:12.5px; color:#444;"></div>
                            <small class="text-muted" style="font-size:11.5px;">You can select multiple files. Supported: PDF, Word, Excel, images, ZIP.</small>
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
window.pdmCurrentStep = window.pdmCurrentStep || 1;
window.pdmMaxReachedStep = window.pdmMaxReachedStep || 1;

function wizardUpdateUI(step) {
    step = parseInt(step, 10) || 1;
    if (step < 1) step = 1;
    if (step > 4) step = 4;

    window.pdmCurrentStep = step;
    if (step > (window.pdmMaxReachedStep || 1)) {
        window.pdmMaxReachedStep = step;
    }

    // Hide all panels, show active
    document.querySelectorAll('.form-step-panel').forEach(function(p) { p.classList.remove('active'); });
    var panel = document.getElementById('step' + step);
    if (panel) panel.classList.add('active');

    // Update circles and connectors
    for (var i = 1; i <= 4; i++) {
        var circle = document.getElementById('wizCircle' + i);
        var item   = document.getElementById('wizItem'  + i);
        if (circle && item) {
            circle.classList.remove('is-active', 'is-done');
            item.classList.remove('is-active', 'is-done', 'is-clickable');
            if (i < step) {
                circle.classList.add('is-done');
                item.classList.add('is-done');
            } else if (i === step) {
                circle.classList.add('is-active');
                item.classList.add('is-active');
            }
            // Allow jumping to any step already reached (including current)
            if (i <= (window.pdmMaxReachedStep || 1)) {
                item.classList.add('is-clickable');
            }
        }
    }
    // Connectors
    for (var j = 1; j <= 3; j++) {
        var conn = document.getElementById('wizConn' + j);
        if (conn) { conn.classList.toggle('filled', j < step); }
    }

    var formContainer = document.getElementById('formContainer');
    if (formContainer) {
        window.scrollTo({ top: formContainer.offsetTop - 80, behavior: 'smooth' });
    }
}

function wizardGoToStep(targetStep) {
    targetStep = parseInt(targetStep, 10);
    if (!targetStep || targetStep < 1 || targetStep > 4) return;

    var maxReached = window.pdmMaxReachedStep || 1;
    // Only allow going to steps already visited / unlocked
    if (targetStep > maxReached) {
        return;
    }
    if (targetStep === (window.pdmCurrentStep || 1)) {
        return;
    }
    wizardUpdateUI(targetStep);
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

$(document).on('click', '.wizard-step-item.is-clickable', function() {
    var step = parseInt($(this).attr('data-step'), 10);
    wizardGoToStep(step);
});

$(document).on('keydown', '.wizard-step-item.is-clickable', function(e) {
    if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        var step = parseInt($(this).attr('data-step'), 10);
        wizardGoToStep(step);
    }
});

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

function switchEcoDocTab(tab) {
    var isPayment = tab === 'payment';
    $('#ecoDocTabPayment').toggle(isPayment);
    $('#ecoDocTabShipping').toggle(!isPayment);
    $('.pdm-doc-tab-btn').each(function() {
        var active = $(this).attr('data-tab') === tab;
        $(this).toggleClass('active', active);
        if (active) {
            $(this).css({
                borderColor: '#ff8500',
                background: 'rgba(255,133,0,0.08)',
                color: '#ff8500'
            });
        } else {
            $(this).css({
                borderColor: '#e5e7eb',
                background: '#fff',
                color: '#053c7d'
            });
        }
    });
}

function handleMultiDocUpload(input, listId) {
    var list = document.getElementById(listId);
    if (!list) return;
    list.innerHTML = '';
    if (!input.files || !input.files.length) {
        return;
    }
    var html = '<ul style="margin:8px 0 0; padding-left:18px;">';
    for (var i = 0; i < input.files.length; i++) {
        html += '<li style="margin-bottom:4px;"><i class="fas fa-file" style="color:#053c7d; margin-right:6px;"></i>' +
            input.files[i].name +
            ' <span style="color:#888;">(' + formatFileSize(input.files[i].size) + ')</span></li>';
    }
    html += '</ul>';
    list.innerHTML = html;

    var placeholderId = input.id === 'eco_payment_gateway_files' ? 'eco_payment_gateway_text' : 'eco_shipping_docs_text';
    var ph = document.getElementById(placeholderId);
    if (ph) {
        ph.textContent = input.files.length + ' file(s) selected';
        ph.classList.add('has-file');
    }
}

function addMultiLinkRow(listId, inputName, placeholder) {
    var list = document.getElementById(listId);
    if (!list) return;
    var row = document.createElement('div');
    row.className = 'multi-link-row';
    row.style.cssText = 'display:flex; gap:8px; align-items:center; margin-bottom:8px;';
    row.innerHTML =
        '<input type="text" name="' + inputName + '" class="kjhdsf" placeholder="' + (placeholder || 'https://...') + '" style="flex:1; border-radius:10px; height:44px; padding:10px 15px; font-size:14px;">' +
        '<button type="button" class="btn-nav-prev" style="padding:8px 12px; height:44px;" onclick="removeMultiLinkRow(this)" title="Remove">&times;</button>';
    list.appendChild(row);
    updateMultiLinkRemoveButtons(listId);
    row.querySelector('input').focus();
}

function removeMultiLinkRow(btn) {
    var row = btn.closest('.multi-link-row');
    var list = row ? row.parentElement : null;
    if (!row || !list) return;
    if (list.querySelectorAll('.multi-link-row').length <= 1) {
        row.querySelector('input').value = '';
        return;
    }
    row.remove();
    if (list.id) updateMultiLinkRemoveButtons(list.id);
}

function updateMultiLinkRemoveButtons(listId) {
    var list = document.getElementById(listId);
    if (!list) return;
    var rows = list.querySelectorAll('.multi-link-row');
    rows.forEach(function(row) {
        var btn = row.querySelector('button');
        if (btn) btn.disabled = rows.length <= 1;
    });
}

function collectMultiLinkValues(selector) {
    var values = [];
    $(selector).each(function() {
        var v = ($(this).val() || '').trim();
        if (v) values.push(v);
    });
    return values;
}

function formatFileSize(bytes) {
    if (!bytes && bytes !== 0) return '';
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
}

function handleProductExcelUpload(input) {
    var file = input.files && input.files[0] ? input.files[0] : null;
    if (!file) {
        clearProductExcelUpload();
        return;
    }
    var name = file.name.toLowerCase();
    var ok = /\.(csv|xls|xlsx)$/.test(name);
    if (!ok) {
        alert('Please upload a valid Excel/CSV file (.xlsx, .xls, or .csv).');
        clearProductExcelUpload();
        return;
    }
    $('#eco_prod_excel_name').val(file.name);
    $('#ecoProdExcelName').text(file.name);
    $('#ecoProdExcelSize').text('(' + formatFileSize(file.size) + ')');
    $('#ecoProdExcelInfo').slideDown(200);
    $('#ecoProdExcelDropzone').css({
        'border-color': '#217346',
        'background': 'rgba(33,115,70,0.06)'
    });
}

function clearProductExcelUpload() {
    var input = document.getElementById('eco_prod_excel');
    if (input) input.value = '';
    $('#eco_prod_excel_name').val('');
    $('#ecoProdExcelName').text('');
    $('#ecoProdExcelSize').text('');
    $('#ecoProdExcelInfo').hide();
    $('#ecoProdExcelDropzone').css({
        'border-color': '#053c7d',
        'background': '#f8fafc'
    });
}

$(document).ready(function() {
    var dropzone = document.getElementById('ecoProdExcelDropzone');
    var fileInput = document.getElementById('eco_prod_excel');
    if (dropzone && fileInput) {
        ['dragenter', 'dragover'].forEach(function(evt) {
            dropzone.addEventListener(evt, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.style.borderColor = '#ff8500';
                dropzone.style.background = 'rgba(255,133,0,0.06)';
            });
        });
        ['dragleave', 'drop'].forEach(function(evt) {
            dropzone.addEventListener(evt, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.style.borderColor = '#053c7d';
                dropzone.style.background = '#f8fafc';
            });
        });
        dropzone.addEventListener('drop', function(e) {
            var files = e.dataTransfer && e.dataTransfer.files;
            if (!files || !files.length) return;
            try {
                var dt = new DataTransfer();
                dt.items.add(files[0]);
                fileInput.files = dt.files;
            } catch (err) {
                // Fallback: some browsers block assigning files; ask user to click browse
                alert('Please click the upload area and select your Excel/CSV file.');
                return;
            }
            handleProductExcelUpload(fileInput);
        });
    }
});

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

    // Standard Legal Card toggle + show upload area when selected
    $(document).on('click', '.std-legal-card .slc-toggle-area', function(e) {
        e.preventDefault();
        var $card = $(this).closest('.std-legal-card');
        var $check = $card.find('.slc-check');
        var checked = !$check.prop('checked');
        $check.prop('checked', checked);
        if (checked) {
            $card.addClass('slc-selected');
            $card.find('.slc-upload-area').slideDown(200);
        } else {
            $card.removeClass('slc-selected');
            $card.find('.slc-upload-area').slideUp(200);
        }
    });
    // Init selected state from pre-checked defaults
    $('.std-legal-card').each(function() {
        if ($(this).find('.slc-check').prop('checked')) {
            $(this).addClass('slc-selected');
            $(this).find('.slc-upload-area').show();
        }
    });

    // Pill Selection Logic
    $(document).on('click', '.pill-group:not(.multi-select) .pill-item', function() {
        var $group = $(this).closest('.pill-group');
        $group.find('.pill-item').removeClass('selected');
        $(this).addClass('selected');
        var val = $(this).attr('data-value');
        $group.find('input[type="hidden"]').first().val(val);

        if ($group.attr('data-name') === 'return_accept') {
            if (val === 'Yes, accept returns') {
                $('#returnDetailsContainer').slideDown(300);
            } else {
                $('#returnDetailsContainer').slideUp(300);
            }
        }

        if ($group.attr('data-name') === 'return_window') {
            if (val === 'Custom') {
                $('#eco_return_window_detail').slideDown(200);
                setTimeout(function() {
                    $('#eco_return_window_detail input').first().focus();
                }, 220);
            } else {
                $('#eco_return_window_detail').slideUp(200);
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

    // Multi-select Pill Logic (with optional per-option text fields)
    $(document).on('click', '.pill-group.multi-select .pill-item', function(e) {
        if ($(e.target).closest('.pill-detail-field').length) {
            return;
        }
        var $group = $(this).closest('.pill-group');
        var $option = $(this).closest('.pill-option');
        if (!$option.length) {
            $option = $(this);
        }
        var val = $option.attr('data-value') || $(this).attr('data-value');
        var noneValue = $group.attr('data-none-value') || '';

        $(this).toggleClass('selected');
        var isSelected = $(this).hasClass('selected');

        // "None" behaves like Free shipping: exclusive, no text field
        if (noneValue && val === noneValue) {
            if (isSelected) {
                $group.find('.pill-item').not(this).removeClass('selected');
                $group.find('.pill-detail-field').hide();
                $group.find('.pill-detail-input').val('');
            }
        } else if (noneValue) {
            $group.find('.pill-option[data-value="' + noneValue + '"] .pill-item').removeClass('selected');
        }

        if ($option.attr('data-needs-detail') === '1') {
            var $detail = $option.find('.pill-detail-field');
            if (isSelected) {
                $detail.slideDown(200);
                setTimeout(function() {
                    $detail.find('input').first().focus();
                }, 220);
            } else {
                $detail.slideUp(200);
                $detail.find('input').val('');
            }
        }

        syncMultiSelectPillGroup($group);
    });

    $(document).on('input', '.pill-detail-input', function() {
        var $group = $(this).closest('.pill-group.multi-select');
        if ($group.length) {
            syncMultiSelectPillGroup($group);
        }
    });

    function syncMultiSelectPillGroup($group) {
        var selectedVals = [];
        var detailParts = [];
        $group.find('.pill-item.selected').each(function() {
            var $option = $(this).closest('.pill-option');
            var value = $option.attr('data-value') || $(this).attr('data-value');
            selectedVals.push(value);
            if ($option.attr('data-needs-detail') === '1') {
                var note = ($option.find('.pill-detail-input').val() || '').trim();
                if (note) {
                    detailParts.push(value + ': ' + note);
                }
            }
        });

        var $mainHidden = $group.find('input[type="hidden"]').eq(0);
        var $detailHidden = $group.find('input[type="hidden"]').eq(1);
        $mainHidden.val(selectedVals.join(', '));
        if ($detailHidden.length) {
            $detailHidden.val(detailParts.join(' | '));
        }
    }

    // Charge Card Selection Logic (shipping + refund method)
    $(document).on('click', '.charge-card-grid .charge-card', function(e) {
        if ($(e.target).closest('.cc-detail-field').length) {
            return;
        }
        var $grid = $(this).closest('.charge-card-grid');
        var $card = $(this);
        var val = $card.attr('data-value');
        $grid.find('.charge-card').removeClass('selected');
        $card.addClass('selected');

        var $typeHidden = $grid.find('input[name="eco_ship_charge_type"], input[name="eco_return_refund_method"]').first();
        $typeHidden.val(val);

        $grid.find('.cc-detail-field').hide();
        if ($card.attr('data-needs-detail') === '1') {
            var $detail = $card.find('.cc-detail-field');
            $detail.slideDown(200);
            setTimeout(function() {
                $detail.find('input').first().focus();
            }, 220);
        }
        syncChargeCardDetails($grid);
    });

    $(document).on('input', '.charge-detail-input', function() {
        syncChargeCardDetails($(this).closest('.charge-card-grid'));
    });

    function syncChargeCardDetails($grid) {
        if (!$grid || !$grid.length) return;
        var $selected = $grid.find('.charge-card.selected');
        var detail = '';
        if ($selected.length && $selected.attr('data-needs-detail') === '1') {
            detail = ($selected.find('.charge-detail-input').val() || '').trim();
        }
        var $detailHidden = $grid.find('input[name="eco_ship_charge_details"], input[name="eco_return_refund_method_details"]').first();
        if ($detailHidden.length) {
            $detailHidden.val(detail);
        }
    }

    function toggleTrackingUrlField(show) {
        var $box = $('#eco_ship_tracking_link_container');
        if (!$box.length) return;
        if (show) {
            $box.stop(true, true).slideDown(250);
            setTimeout(function() {
                $('#eco_ship_tracking_url').trigger('focus');
            }, 260);
        } else {
            $box.stop(true, true).slideUp(200);
        }
    }

    // Order tracking URL field when toggle is ON
    $(document).on('change', 'input[name="eco_ship_feature_tracking"]', function() {
        toggleTrackingUrlField($(this).is(':checked'));
    });

    // Backup: clicking the switch UI always syncs the URL field
    $(document).on('click', 'input[name="eco_ship_feature_tracking"], label.pdm-switch:has(input[name="eco_ship_feature_tracking"])', function() {
        var $input = $(this).is('input') ? $(this) : $(this).find('input[name="eco_ship_feature_tracking"]');
        setTimeout(function() {
            toggleTrackingUrlField($input.is(':checked'));
        }, 0);
    });

    // Sync if already checked (e.g. restored draft)
    if ($('input[name="eco_ship_feature_tracking"]').is(':checked')) {
        $('#eco_ship_tracking_link_container').show();
    }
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
                ['privacy', 'terms', 'disclaimer', 'shipping', 'refund'].forEach(function(key) {
                    var input = document.getElementById('web_legal_file_' + key);
                    if (input && input.files && input.files.length > 0) {
                        detailsText += "   Uploaded " + key + " file: " + input.files[0].name + "\n";
                    }
                });
            }
            detailsText += "\n";

            detailsText += "7. REFERENCE/COMPETITOR WEBSITES:\n";
            var webRefs = collectMultiLinkValues('input[name="web_references[]"]');
            detailsText += "   " + (webRefs.length ? webRefs.join('\n   ') : 'None') + "\n";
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
            var shipChargeDetail = ($('input[name="eco_ship_charge_details"]').val() || '').trim();
            if (shipChargeDetail) {
                detailsText += "   Shipping charge details: " + shipChargeDetail + "\n";
            }
            detailsText += "   Expected delivery time (Domestic): " + $('input[name="eco_ship_time_dom_min"]').val() + " to " + $('input[name="eco_ship_time_dom_max"]').val() + " business days\n";
            detailsText += "   Expected delivery time (International): " + $('input[name="eco_ship_time_int_min"]').val() + " to " + $('input[name="eco_ship_time_int_max"]').val() + " days\n";
            detailsText += "   Features:\n";
            detailsText += "     Order tracking link: " + ($('input[name="eco_ship_feature_tracking"]').is(':checked') ? "Yes" : "No") + "\n";
            if ($('input[name="eco_ship_feature_tracking"]').is(':checked')) {
                var trackingUrl = ($('input[name="eco_ship_tracking_url"]').val() || '').trim();
                detailsText += "     Order tracking URL: " + (trackingUrl || "Not provided") + "\n";
            }
            detailsText += "     COD (Cash on Delivery): " + ($('input[name="eco_ship_feature_cod"]').is(':checked') ? "Yes" : "No") + "\n";
            detailsText += "     Same-day / express delivery: " + ($('input[name="eco_ship_feature_express"]').is(':checked') ? "Yes" : "No") + "\n";
            detailsText += "   Additional notes: " + $('textarea[name="eco_ship_notes"]').val() + "\n\n";

            detailsText += "4. REFUND & RETURN POLICY:\n";
            detailsText += "   Accepts returns: " + $('input[name="eco_return_accept"]').val() + "\n";
            detailsText += "   Return window: " + $('input[name="eco_return_window"]').val() + "\n";
            var returnWindowCustom = ($('input[name="eco_return_window_custom"]').val() || '').trim();
            if (returnWindowCustom) {
                detailsText += "   Custom return window: " + returnWindowCustom + "\n";
            }
            detailsText += "   Refund method: " + $('input[name="eco_return_refund_method"]').val() + "\n";
            var refundMethodDetail = ($('input[name="eco_return_refund_method_details"]').val() || '').trim();
            if (refundMethodDetail) {
                detailsText += "   Refund method details: " + refundMethodDetail + "\n";
            }
            detailsText += "   Return conditions: " + $('input[name="eco_return_conditions"]').val() + "\n";
            var returnCondDetails = ($('input[name="eco_return_conditions_details"]').val() || '').trim();
            if (returnCondDetails) {
                detailsText += "   Return condition details: " + returnCondDetails + "\n";
            }
            detailsText += "   Non-returnable items: " + $('input[name="eco_return_non_returnable"]').val() + "\n";
            var nonReturnDetails = ($('input[name="eco_return_non_returnable_details"]').val() || '').trim();
            if (nonReturnDetails) {
                detailsText += "   Non-returnable details: " + nonReturnDetails + "\n";
            }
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
            detailsText += "   Pages Selected: " + (ecoLegal.length ? ecoLegal.join(', ') : 'None') + "\n";
            ['privacy', 'terms', 'disclaimer', 'shipping', 'refund'].forEach(function(key) {
                var input = document.getElementById('eco_legal_file_' + key);
                if (input && input.files && input.files.length > 0) {
                    detailsText += "   Uploaded " + key + " file: " + input.files[0].name + "\n";
                }
            });
            detailsText += "\n";

            detailsText += "9. REFERENCE/COMPETITOR WEBSITES:\n";
            var ecoRefs = collectMultiLinkValues('input[name="eco_references[]"]');
            detailsText += "   " + (ecoRefs.length ? ecoRefs.join('\n   ') : 'None') + "\n\n";

            detailsText += "10. PRODUCT DETAILS:\n";
            var excelName = ($('#eco_prod_excel_name').val() || '').trim();
            var excelInput = document.getElementById('eco_prod_excel');
            if (excelInput && excelInput.files && excelInput.files.length > 0) {
                detailsText += "   Products uploaded via Excel/CSV: " + excelInput.files[0].name + "\n";
            } else if (excelName) {
                detailsText += "   Products uploaded via Excel/CSV: " + excelName + "\n";
            } else {
                detailsText += "   Products Excel/CSV: Not uploaded\n";
            }
            var imageLinks = collectMultiLinkValues('input[name="eco_prod_image_links[]"]');
            detailsText += "   Product image drive links: " + (imageLinks.length ? imageLinks.join(' | ') : 'None') + "\n";
            detailsText += "   Product Video Link: " + ($('input[name="eco_prod_video"]').val() || '') + "\n\n";

            detailsText += "11. COUPONS & DISCOUNTS:\n";
            detailsText += "    Discount Type: " + $('input[name="eco_coupon_type"]').val() + "\n";
            var couponTypeDetails = ($('input[name="eco_coupon_type_details"]').val() || '').trim();
            if (couponTypeDetails) {
                detailsText += "    Discount Values: " + couponTypeDetails + "\n";
            }
            var flatCoupon = ($('input[name="eco_coupon_flat_value"]').val() || '').trim();
            var pctCoupon = ($('input[name="eco_coupon_percent_value"]').val() || '').trim();
            if (flatCoupon) detailsText += "    Flat Amount Value: " + flatCoupon + "\n";
            if (pctCoupon) detailsText += "    Percentage Value: " + pctCoupon + "\n";
            detailsText += "    Sample Code: " + $('input[name="eco_coupon_sample"]').val() + "\n";
            detailsText += "    Applicable On: " + $('input[name="eco_coupon_applicable"]').val() + "\n";
            detailsText += "    Minimum Order Value: " + $('input[name="eco_coupon_min_val"]').val() + "\n\n";

            detailsText += "12. PAYMENT GATEWAY & SHIPPING DOCUMENTS:\n";
            var payFiles = document.getElementById('eco_payment_gateway_files');
            if (payFiles && payFiles.files && payFiles.files.length) {
                var payNames = [];
                for (var pi = 0; pi < payFiles.files.length; pi++) payNames.push(payFiles.files[pi].name);
                detailsText += "   Payment gateway files: " + payNames.join(', ') + "\n";
            } else {
                detailsText += "   Payment gateway files: None\n";
            }
            var shipFiles = document.getElementById('eco_shipping_docs_files');
            if (shipFiles && shipFiles.files && shipFiles.files.length) {
                var shipNames = [];
                for (var si = 0; si < shipFiles.files.length; si++) shipNames.push(shipFiles.files[si].name);
                detailsText += "   Shipping files: " + shipNames.join(', ') + "\n";
            } else {
                detailsText += "   Shipping files: None\n";
            }
            detailsText += "\n";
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

        ['privacy', 'terms', 'disclaimer', 'shipping', 'refund'].forEach(function(key) {
            var webInput = document.getElementById('web_legal_file_' + key);
            if (webInput && webInput.files && webInput.files.length > 0) {
                formData.append('web_legal_file_' + key, webInput.files[0]);
            }
            var ecoInput = document.getElementById('eco_legal_file_' + key);
            if (ecoInput && ecoInput.files && ecoInput.files.length > 0) {
                formData.append('eco_legal_file_' + key, ecoInput.files[0]);
            }
        });

        var prodExcel = $('#eco_prod_excel')[0];
        if (prodExcel && prodExcel.files.length > 0) {
            formData.append('eco_prod_excel', prodExcel.files[0]);
        }

        var payGatewayFiles = document.getElementById('eco_payment_gateway_files');
        if (payGatewayFiles && payGatewayFiles.files.length > 0) {
            for (var pg = 0; pg < payGatewayFiles.files.length; pg++) {
                formData.append('eco_payment_gateway_files[]', payGatewayFiles.files[pg]);
            }
        }
        var shippingDocFiles = document.getElementById('eco_shipping_docs_files');
        if (shippingDocFiles && shippingDocFiles.files.length > 0) {
            for (var sd = 0; sd < shippingDocFiles.files.length; sd++) {
                formData.append('eco_shipping_docs_files[]', shippingDocFiles.files[sd]);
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
    $('#otpDebugBox').hide();
    $('#otpDebugCode').text('');
    $('#otpSentMessage').html(
        "We've sent a 6-digit OTP to verify your mobile number <strong style=\"color:#053c7d;\">" +
        $('<div>').text(phone).html() +
        "</strong>."
    );
    $('#otpModal').fadeIn(200);

    if (!forceResend && window.lastOtpSentPhone === phone) {
        return;
    }
    
    window.lastOtpSentPhone = phone;

    $('#btnVerifyOtp').prop('disabled', true).text('Sending OTP...');

    $.ajax({
        url: 'send-otp.php',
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
                if (res.message) {
                    $('#otpSentMessage').text(res.message);
                }
                if (res.otp_debug) {
                    $('#otpDebugCode').text(res.otp_debug);
                    $('#otpDebugBox').slideDown(150);
                    $('#otp_code_input').val(res.otp_debug);
                    console.log('OTP debug:', res.otp_debug);
                } else {
                    $('#otpDebugBox').hide();
                }
                if (!res.sms_sent) {
                    // Keep modal open; user can use email OTP / debug OTP
                }
            } else {
                window.lastOtpSentPhone = null;
                alert('Error sending OTP: ' + (res.error || 'Unknown error'));
            }
        },
        error: function(xhr) {
            window.lastOtpSentPhone = null;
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
        url: 'verify-otp.php',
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
    if (draftData['eco_ship_feature_tracking']) {
        $('input[name="eco_ship_feature_tracking"]').prop('checked', true);
        $('#eco_ship_tracking_link_container').show();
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
            $(this).find('.slc-upload-area').show();
        } else {
            $(this).removeClass('slc-selected');
            $(this).find('.slc-upload-area').hide();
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
        var $group = $(this);
        var $hiddenInput = $group.find('input[type="hidden"]').first();
        var val = $hiddenInput.val();
        if (!val) return;

        var vals = val.split(', ');
        $group.find('.pill-item').removeClass('selected');
        $group.find('.pill-detail-field').hide();

        if ($group.find('.pill-option').length) {
            $group.find('.pill-option').each(function() {
                var $option = $(this);
                var optionVal = $option.attr('data-value');
                if (vals.includes(optionVal)) {
                    $option.find('.pill-item').addClass('selected');
                    if ($option.attr('data-needs-detail') === '1') {
                        $option.find('.pill-detail-field').show();
                    }
                }
            });
        } else {
            $group.find('.pill-item').each(function() {
                if (vals.includes($(this).attr('data-value'))) {
                    $(this).addClass('selected');
                }
            });
        }

        if ($group.attr('data-name') === 'return_window' && vals.includes('Custom')) {
            $('#eco_return_window_detail').show();
        }
    });

    // Restore charge-card selections + detail fields
    ['eco_ship_charge_type', 'eco_return_refund_method'].forEach(function(name) {
        var val = draftData[name];
        if (!val) return;
        var $hidden = $('input[name="' + name + '"]');
        var $grid = $hidden.closest('.charge-card-grid');
        $grid.find('.charge-card').removeClass('selected');
        $grid.find('.cc-detail-field').hide();
        var $card = $grid.find('.charge-card[data-value="' + val + '"]');
        if ($card.length) {
            $card.addClass('selected');
            if ($card.attr('data-needs-detail') === '1') {
                $card.find('.cc-detail-field').show();
            }
        }
    });

    var savedStep = parseInt(draftData['current_draft_step'] || 1);
    if (savedStep > 1) {
        window.pdmMaxReachedStep = Math.max(window.pdmMaxReachedStep || 1, savedStep);
        wizardUpdateUI(savedStep);
    } else {
        wizardUpdateUI(1);
    }
}

function saveDraft() {
    var $btn = $('.pdm-draft-btn');
    var originalHtml = $btn.html();
    $btn.prop('disabled', true).text('Saving Draft...');

    var formData = $('#requirementsForm').serialize() + '&current_draft_step=' + (window.pdmCurrentStep || 1);

    $.ajax({
        url: 'save-draft.php',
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
