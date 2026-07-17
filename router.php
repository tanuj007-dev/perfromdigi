<?php
/**
 * Router for: php -S localhost:8080 router.php
 * (PHP built-in server does not read .htaccess)
 */
declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri = rawurldecode($uri);

// Serve PHP files by executing them instead of static serving
if (preg_match('/\.php$/', $uri) && is_file(__DIR__ . $uri)) {
    require __DIR__ . $uri;
    return true;
}

if ($uri === '/mailer' || $uri === '/mailer/') {
    require __DIR__ . '/mailer.php';
    return true;
}

if ($uri === '/requirement-submit' || $uri === '/requirement-submit.php') {
    require __DIR__ . '/requirement-submit.php';
    return true;
}

if ($uri === '/admin' || $uri === '/admin.php') {
    require __DIR__ . '/admin.php';
    return true;
}

$aliases = [
    '/contact_us' => 'contact-us.php',
    '/contact_us.php' => 'contact-us.php',
    '/thank_you' => 'thank_you.php',
    '/thank_you.php' => 'thank_you.php',
];
if (isset($aliases[$uri])) {
    require __DIR__ . '/' . $aliases[$uri];
    return true;
}

$file = __DIR__ . $uri;

if ($uri !== '/' && is_file($file)) {
    return false;
}

if ($uri !== '/' && is_file($file . '.php')) {
    require $file . '.php';
    return true;
}

if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return true;
}

http_response_code(404);
echo '404 Not Found';
return true;
