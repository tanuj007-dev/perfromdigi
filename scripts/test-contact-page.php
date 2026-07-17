<?php
declare(strict_types=1);

$html = file_get_contents('http://127.0.0.1:8080/contact-us.php');
if ($html === false) {
    fwrite(STDERR, "Failed to fetch contact page\n");
    exit(1);
}

$constCount = preg_match_all('/\b(const|var)\s+PDM_USE_(GOOGLE|STATIC)_CAPTCHA\b/', $html, $m);
echo "PDM_USE_* declarations: {$constCount}\n";
if ($constCount > 2) {
    echo "FAIL: duplicate captcha flag declarations\n";
    exit(1);
}

if (strpos($html, "submit.contactMailer") === false) {
    echo "FAIL: contact submit handler missing\n";
    exit(1);
}

if (strpos($html, 'id="contactSubmitBtn"') === false) {
    echo "FAIL: contact submit button missing\n";
    exit(1);
}

echo "OK: contact page markup and scripts look valid\n";
