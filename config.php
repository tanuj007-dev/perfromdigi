<?php
/**
 * App config — loads .env from project root (copy .env.example → .env).
 */
declare(strict_types=1);

if (!function_exists('pdm_load_env')) {
    function pdm_load_env(string $path): void
    {
        if (!is_readable($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            if (!str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\"'");

            if ($key !== '' && !array_key_exists($key, $_ENV)) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
            }
        }
    }
}

pdm_load_env(__DIR__ . DIRECTORY_SEPARATOR . '.env');

if (!function_exists('pdm_env')) {
    function pdm_env(string $key, ?string $default = null): ?string
    {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false || $value === '') {
            return $default;
        }
        return (string) $value;
    }
}

if (!function_exists('pdm_env_bool')) {
    function pdm_env_bool(string $key, bool $default = false): bool
    {
        $value = strtolower((string) (pdm_env($key) ?? ''));
        if ($value === '') {
            return $default;
        }
        return in_array($value, ['1', 'true', 'yes', 'on'], true);
    }
}

if (!function_exists('pdm_skip_recaptcha')) {
    function pdm_skip_recaptcha(): bool
    {
        return pdm_env_bool('SKIP_RECAPTCHA', false);
    }
}

if (!function_exists('pdm_recaptcha_site_key')) {
    function pdm_recaptcha_site_key(): string
    {
        return pdm_env('RECAPTCHA_SITEKEY', '6LcxwRssAAAAAJHXzIoi3xxj1_dXsOA7KEEUG4Ay') ?? '';
    }
}

if (!function_exists('pdm_recaptcha_enabled')) {
    function pdm_recaptcha_enabled(): bool
    {
        if (!function_exists('pdm_captcha_mode')) {
            require_once __DIR__ . '/includes/captcha.php';
        }
        return pdm_captcha_enabled() && pdm_captcha_mode() === 'google';
    }
}

if (!function_exists('pdm_is_local')) {
    function pdm_is_local(): bool
    {
        if (pdm_env('APP_ENV', '') === 'local') {
            return true;
        }
        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''));
        $host = explode(':', $host)[0];
        return in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    }
}
