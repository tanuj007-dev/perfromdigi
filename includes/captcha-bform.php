<?php
/**
 * Injects static checkbox captcha into modal bform elements.
 */
declare(strict_types=1);

require_once __DIR__ . '/captcha.php';

if (!pdm_captcha_enabled() || pdm_captcha_mode() === 'google') {
    return;
}

$token = pdm_captcha_token();
$brandUrl = pdm_captcha_brand_url();

include __DIR__ . '/captcha-static-styles.php';
?>
<script>
(function () {
    var token = <?= json_encode($token, JSON_THROW_ON_ERROR) ?>;
    var brandUrl = <?= json_encode($brandUrl, JSON_THROW_ON_ERROR) ?>;

    function pdmInitBformStaticCaptcha() {
        document.querySelectorAll('form.bform').forEach(function (form, index) {
            if (form.dataset.staticCaptchaReady === '1') {
                return;
            }
            form.dataset.staticCaptchaReady = '1';

            var submitBtn = form.querySelector('button[type="submit"]');
            if (!submitBtn) {
                return;
            }

            var id = 'static_human_check_bform_' + index;
            var wrap = document.createElement('div');
            wrap.className = 'pdm-captcha-box pdm-static-captcha';
            wrap.innerHTML =
                '<input type="checkbox" name="static_human_check" id="' + id + '" value="1" required>' +
                '<label class="pdm-captcha-label" for="' + id + '">I\'m not a robot</label>' +
                '<div class="pdm-captcha-brand"><img src="' + brandUrl + '" alt="reCAPTCHA" width="68" height="60"></div>' +
                '<input type="hidden" name="pdm_captcha_token" value="' + token + '">';

            submitBtn.parentNode.insertBefore(wrap, submitBtn);
            submitBtn.disabled = true;

            var cb = wrap.querySelector('input[type="checkbox"]');
            cb.addEventListener('change', function () {
                submitBtn.disabled = !cb.checked;
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', pdmInitBformStaticCaptcha);
    } else {
        pdmInitBformStaticCaptcha();
    }
})();
</script>
