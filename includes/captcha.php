<?php
/**
 * Static checkbox captcha (no Google API) — "I'm not a robot" style.
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';

if (!function_exists('pdm_session_start')) {
    function pdm_session_start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
    }
}

if (!function_exists('pdm_captcha_mode')) {
    function pdm_captcha_mode(): string
    {
        return strtolower(pdm_env('CAPTCHA_MODE', 'static') ?? 'static');
    }
}

if (!function_exists('pdm_captcha_enabled')) {
    function pdm_captcha_enabled(): bool
    {
        $mode = pdm_captcha_mode();
        if (in_array($mode, ['off', 'none', 'false', '0'], true)) {
            return false;
        }
        if ($mode === 'google') {
            return !pdm_skip_recaptcha() && pdm_recaptcha_site_key() !== '';
        }
        return in_array($mode, ['static', 'checkbox'], true);
    }
}

if (!function_exists('pdm_captcha_token')) {
    function pdm_captcha_token(): string
    {
        pdm_session_start();
        if (empty($_SESSION['pdm_captcha_token'])) {
            $_SESSION['pdm_captcha_token'] = bin2hex(random_bytes(16));
        }
        return (string) $_SESSION['pdm_captcha_token'];
    }
}

if (!function_exists('pdm_verify_static_captcha')) {
    function pdm_verify_static_captcha(): array
    {
        pdm_session_start();

        $checked = (string) ($_POST['static_human_check'] ?? '');
        if (!in_array($checked, ['1', 'on'], true)) {
            return ['ok' => false, 'error' => 'Please confirm you are not a robot.'];
        }

        $token = (string) ($_POST['pdm_captcha_token'] ?? '');
        $expected = (string) ($_SESSION['pdm_captcha_token'] ?? '');
        unset($_SESSION['pdm_captcha_token']);

        if ($expected === '' || $token === '' || !hash_equals($expected, $token)) {
            return ['ok' => false, 'error' => 'Security check expired. Please refresh the page and try again.'];
        }

        return ['ok' => true];
    }
}

if (!function_exists('pdm_captcha_brand_url')) {
    function pdm_captcha_brand_url(): string
    {
        return 'images/jqNhK.gif';
    }
}

if (!function_exists('pdm_verify_captcha')) {
    function pdm_verify_captcha(): array
    {
        if (!pdm_captcha_enabled()) {
            return ['ok' => true];
        }
        if (pdm_captcha_mode() === 'google') {
            return pdm_verify_recaptcha((string) ($_POST['g-recaptcha-response'] ?? ''));
        }
        return pdm_verify_static_captcha();
    }
}
