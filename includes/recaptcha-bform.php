<?php
/**
 * reCAPTCHA widget + init for modal bform submissions (included from footer).
 */
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

if (!pdm_recaptcha_enabled()) {
    return;
}

$siteKey = pdm_recaptcha_site_key();
?>
<script>
window.PDM_RECAPTCHA_SITEKEY = <?= json_encode($siteKey, JSON_THROW_ON_ERROR) ?>;

function pdmInitBformRecaptcha() {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', pdmInitBformRecaptcha, { once: true });
        return;
    }
    if (typeof grecaptcha === 'undefined' || typeof grecaptcha.render !== 'function') {
        return;
    }
    if (window.pdmBformRecaptchaDone) {
        return;
    }
    window.pdmBformRecaptchaDone = true;

    document.querySelectorAll('form.bform').forEach(function (form, index) {
        if (form.dataset.recaptchaReady === '1') {
            return;
        }
        form.dataset.recaptchaReady = '1';

        var submitBtn = form.querySelector('button[type="submit"]');
        if (!submitBtn) {
            return;
        }

        var wrap = document.createElement('div');
        wrap.className = 'mb-3 pdm-recaptcha-wrap';
        var widgetEl = document.createElement('div');
        widgetEl.id = 'pdm-bform-recaptcha-' + index;
        wrap.appendChild(widgetEl);
        submitBtn.parentNode.insertBefore(wrap, submitBtn);

        var widgetId = grecaptcha.render(widgetEl.id, {
            sitekey: window.PDM_RECAPTCHA_SITEKEY
        });

        form.addEventListener('submit', function (event) {
            var token = grecaptcha.getResponse(widgetId);
            if (!token) {
                event.preventDefault();
                alert('Please verify you are not a robot.');
                return;
            }
            var hidden = form.querySelector('input[name="g-recaptcha-response"]');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'g-recaptcha-response';
                form.appendChild(hidden);
            }
            hidden.value = token;
        });
    });
}
</script>
<script src="https://www.google.com/recaptcha/api.js?onload=pdmInitBformRecaptcha&render=explicit" async defer></script>
