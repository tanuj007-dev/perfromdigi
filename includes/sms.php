<?php
/**
 * SMS OTP sender — Fast2SMS / MSG91 / Twilio, or local log mode.
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';

if (!function_exists('pdm_normalize_phone')) {
    function pdm_normalize_phone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            return substr($digits, 2);
        }
        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            return substr($digits, 1);
        }
        return $digits;
    }
}

if (!function_exists('pdm_sms_provider')) {
    function pdm_sms_provider(): string
    {
        $provider = strtolower(trim((string) (pdm_env('SMS_PROVIDER', '') ?? '')));
        if ($provider !== '') {
            return $provider;
        }
        return pdm_is_local() ? 'log' : 'log';
    }
}

if (!function_exists('pdm_send_sms')) {
    /**
     * @return array{success: bool, error?: string, provider: string, debug?: string}
     */
    function pdm_send_sms(string $phone, string $message): array
    {
        $normalized = pdm_normalize_phone($phone);
        if ($normalized === '' || strlen($normalized) < 10) {
            return ['success' => false, 'error' => 'Invalid mobile number.', 'provider' => 'none'];
        }

        $provider = pdm_sms_provider();
        $dataDir = dirname(__DIR__) . '/data';
        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0755, true);
        }
        file_put_contents(
            $dataDir . '/sms_log.txt',
            sprintf("[%s] provider=%s to=%s msg=%s\n", date('Y-m-d H:i:s'), $provider, $normalized, $message),
            FILE_APPEND
        );

        if ($provider === 'log' || $provider === 'none') {
            return [
                'success' => true,
                'provider' => 'log',
                'debug' => pdm_is_local() ? $message : null,
            ];
        }

        try {
            return match ($provider) {
                'fast2sms' => pdm_sms_fast2sms($normalized, $message),
                'msg91' => pdm_sms_msg91($normalized, $message),
                'twilio' => pdm_sms_twilio($normalized, $message),
                default => ['success' => false, 'error' => 'Unknown SMS_PROVIDER: ' . $provider, 'provider' => $provider],
            };
        } catch (Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage(), 'provider' => $provider];
        }
    }
}

if (!function_exists('pdm_sms_http_post')) {
    /**
     * @param array<string, string> $headers
     * @return array{ok: bool, body: string, code: int}
     */
    function pdm_sms_http_post(string $url, string $body, array $headers = []): array
    {
        $ch = curl_init($url);
        $hdrs = array_merge(['Content-Type: application/json'], $headers);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $hdrs,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);
        $response = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        if ($response === false) {
            return ['ok' => false, 'body' => $err ?: 'cURL failed', 'code' => 0];
        }
        return ['ok' => $code >= 200 && $code < 300, 'body' => (string) $response, 'code' => $code];
    }
}

if (!function_exists('pdm_sms_fast2sms')) {
    function pdm_sms_fast2sms(string $phone, string $message): array
    {
        $apiKey = pdm_env('FAST2SMS_API_KEY', '') ?? '';
        if ($apiKey === '') {
            return ['success' => false, 'error' => 'FAST2SMS_API_KEY is not configured.', 'provider' => 'fast2sms'];
        }

        $route = strtolower(trim((string) (pdm_env('FAST2SMS_ROUTE', 'q') ?? 'q')));
        if ($route === '') {
            $route = 'q';
        }

        $payload = json_encode([
            'route' => $route,
            'message' => $message,
            'language' => 'english',
            'flash' => 0,
            'numbers' => $phone,
        ], JSON_THROW_ON_ERROR);

        $res = pdm_sms_http_post('https://www.fast2sms.com/dev/bulkV2', $payload, [
            'authorization: ' . $apiKey,
        ]);

        $decoded = json_decode($res['body'], true);
        $ok = !empty($decoded['return']) || ($res['ok'] && isset($decoded['request_id']));
        $errMsg = is_array($decoded['message'] ?? null)
            ? implode(', ', $decoded['message'])
            : (string)($decoded['message'] ?? $res['body'] ?: 'Fast2SMS request failed');
        return [
            'success' => (bool)$ok,
            'error' => $ok ? null : $errMsg,
            'provider' => 'fast2sms',
            'raw' => $res['body'],
        ];
    }
}

if (!function_exists('pdm_sms_msg91')) {
    function pdm_sms_msg91(string $phone, string $message): array
    {
        $authKey = pdm_env('MSG91_AUTH_KEY', '') ?? '';
        $sender = pdm_env('MSG91_SENDER_ID', 'PDMOTP') ?? 'PDMOTP';
        $templateId = pdm_env('MSG91_TEMPLATE_ID', '') ?? '';
        if ($authKey === '') {
            return ['success' => false, 'error' => 'MSG91_AUTH_KEY is not configured.', 'provider' => 'msg91'];
        }

        // Prefer Flow API when template is set; otherwise send raw SMS.
        if ($templateId !== '') {
            $otp = '';
            if (preg_match('/\b(\d{4,8})\b/', $message, $m)) {
                $otp = $m[1];
            }
            $payload = json_encode([
                'template_id' => $templateId,
                'sender' => $sender,
                'short_url' => '0',
                'recipients' => [[
                    'mobiles' => '91' . $phone,
                    'var' => $otp !== '' ? $otp : $message,
                    'OTP' => $otp !== '' ? $otp : $message,
                ]],
            ], JSON_THROW_ON_ERROR);
            $res = pdm_sms_http_post('https://control.msg91.com/api/v5/flow', $payload, [
                'authkey: ' . $authKey,
            ]);
        } else {
            $payload = json_encode([
                'sender' => $sender,
                'route' => '4',
                'country' => '91',
                'sms' => [[
                    'message' => $message,
                    'to' => [$phone],
                ]],
            ], JSON_THROW_ON_ERROR);
            $res = pdm_sms_http_post('https://api.msg91.com/api/v2/sendsms', $payload, [
                'authkey: ' . $authKey,
            ]);
        }

        $ok = $res['ok'];
        return [
            'success' => $ok,
            'error' => $ok ? null : ($res['body'] ?: 'MSG91 request failed'),
            'provider' => 'msg91',
        ];
    }
}

if (!function_exists('pdm_sms_twilio')) {
    function pdm_sms_twilio(string $phone, string $message): array
    {
        $sid = pdm_env('TWILIO_ACCOUNT_SID', '') ?? '';
        $token = pdm_env('TWILIO_AUTH_TOKEN', '') ?? '';
        $from = pdm_env('TWILIO_FROM_NUMBER', '') ?? '';
        if ($sid === '' || $token === '' || $from === '') {
            return ['success' => false, 'error' => 'Twilio credentials are not configured.', 'provider' => 'twilio'];
        }

        $to = '+91' . $phone;
        $ch = curl_init("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json");
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'To' => $to,
                'From' => $from,
                'Body' => $message,
            ]),
            CURLOPT_USERPWD => $sid . ':' . $token,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);
        $response = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        $ok = $response !== false && $code >= 200 && $code < 300;
        return [
            'success' => $ok,
            'error' => $ok ? null : ($err ?: (string) $response),
            'provider' => 'twilio',
        ];
    }
}
