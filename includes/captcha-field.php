<?php
/**
 * Static "I'm not a robot" checkbox captcha.
 * Usage: <?php include __DIR__ . '/includes/captcha-field.php'; ?>
 */
declare(strict_types=1);

require_once __DIR__ . '/captcha.php';

if (!pdm_captcha_enabled() || pdm_captcha_mode() === 'google') {
    return;
}

$suffix = preg_replace('/[^a-z0-9_-]/i', '', (string) ($suffix ?? ''));
$checkboxId = 'static_human_check' . $suffix;
$token = pdm_captcha_token();
$brandUrl = pdm_captcha_brand_url();

include __DIR__ . '/captcha-static-styles.php';
?>
<div class="pdm-captcha-box pdm-static-captcha">
    <input
        type="checkbox"
        name="static_human_check"
        id="<?= htmlspecialchars($checkboxId) ?>"
        value="1"
        class="pdm-human-checkbox"
        required
    >
    <label class="pdm-captcha-label" for="<?= htmlspecialchars($checkboxId) ?>">I'm not a robot</label>
    <div class="pdm-captcha-brand">
        <img src="<?= htmlspecialchars($brandUrl) ?>" alt="reCAPTCHA" width="68" height="60">
    </div>
    <input type="hidden" name="pdm_captcha_token" value="<?= htmlspecialchars($token) ?>">
</div>
<script>
(function () {
    var cb = document.getElementById(<?= json_encode($checkboxId, JSON_THROW_ON_ERROR) ?>);
    if (!cb) return;
    var form = cb.closest('form');
    var btn = form ? form.querySelector('button[type="submit"]') : null;
    function sync() {
        if (btn) btn.disabled = !cb.checked;
    }
    cb.addEventListener('change', sync);
    sync();
})();
</script>
