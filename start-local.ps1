# Start PerformDigi site locally (PHP built-in server + optional Mailpit check)
$ErrorActionPreference = "Stop"
$Root = $PSScriptRoot
Set-Location $Root

if (-not (Test-Path "$Root\.env")) {
    Copy-Item "$Root\.env.example" "$Root\.env"
    Write-Host "Created .env from .env.example — edit SMTP settings if needed." -ForegroundColor Yellow
}

if (-not (Test-Path "$Root\vendor\autoload.php")) {
    Write-Host "Installing Composer dependencies..." -ForegroundColor Cyan
    if (Get-Command composer -ErrorAction SilentlyContinue) {
        composer install --no-interaction
    } else {
        Write-Host "Composer not found. Install from https://getcomposer.org/ then run: composer install" -ForegroundColor Red
        exit 1
    }
}

$php = Get-Command php -ErrorAction SilentlyContinue
if (-not $php) {
    Write-Host "PHP not found in PATH. Install PHP 8.1+ and add it to PATH." -ForegroundColor Red
    exit 1
}

$mailpitExe = Join-Path $Root "tools\mailpit.exe"
if (Test-Path $mailpitExe) {
    $mp = Get-Process mailpit -ErrorAction SilentlyContinue
    if (-not $mp) {
        Write-Host "Starting Mailpit (SMTP :1025, inbox http://127.0.0.1:8025)..." -ForegroundColor Cyan
        Start-Process $mailpitExe -WindowStyle Minimized
        Start-Sleep -Seconds 1
    }
} elseif (Get-Command mailpit -ErrorAction SilentlyContinue) {
    $mp = Get-Process mailpit -ErrorAction SilentlyContinue
    if (-not $mp) {
        Start-Process mailpit -WindowStyle Minimized
        Start-Sleep -Seconds 1
    }
} else {
    Write-Host "Mailpit not found. Run: .\scripts\install-mailpit.ps1" -ForegroundColor Yellow
    Write-Host "Or configure Gmail in .env for real email delivery." -ForegroundColor Yellow
}

$port = if ($env:PDM_PORT) { $env:PDM_PORT } else { "8080" }
$url = "http://127.0.0.1:$port"

Write-Host ""
Write-Host "  Site:      $url" -ForegroundColor Green
Write-Host "  Contact:   $url/contact-us.php" -ForegroundColor Green
Write-Host "  Careers:   $url/apply-form.php" -ForegroundColor Green
Write-Host "  Mail UI:   http://127.0.0.1:8025  (if Mailpit is running)" -ForegroundColor Green
Write-Host ""
Write-Host "Press Ctrl+C to stop." -ForegroundColor Gray

& php -S "127.0.0.1:$port" -t $Root "$Root\router.php"
