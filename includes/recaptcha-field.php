<?php
/**
 * Google reCAPTCHA v2 checkbox ("I'm not a robot").
 * Usage: <?php include __DIR__ . '/includes/recaptcha-field.php'; ?>
 *
 * Optional: set $recaptchaCallback = 'myEnableSubmitFn' before include.
 */
declare(strict_types=1);

require_once __DIR__ . '/captcha.php';

if (!pdm_recaptcha_enabled()) {
    return;
}

$recaptchaCallback = $recaptchaCallback ?? '';
$recaptchaDivId = $recaptchaDivId ?? ('recaptcha_' . uniqid('', false));
?>
<div class="mb-3 pdm-google-recaptcha">
    <div
        id="<?= htmlspecialchars($recaptchaDivId) ?>"
        class="g-recaptcha"
        data-sitekey="<?= htmlspecialchars(pdm_recaptcha_site_key()) ?>"
        <?= $recaptchaCallback !== '' ? 'data-callback="' . htmlspecialchars($recaptchaCallback) . '"' : '' ?>
    ></div>
</div>
