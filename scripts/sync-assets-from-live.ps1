# Download static assets referenced in PHP from the live site (for local dev).
param(
    [string]$SiteRoot = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path,
    [string]$BaseUrl = 'https://performdigimonetize.com'
)

$ErrorActionPreference = 'Continue'
$pattern = "(?:href|src)=['""]((?:assets|sass|images|fonts|uploads)/[^'""]+)['""]"

$paths = Get-ChildItem $SiteRoot -Filter '*.php' -File |
    Where-Object { $_.FullName -notmatch '[\\/]vendor[\\/]' } |
    ForEach-Object {
        $content = Get-Content -LiteralPath $_.FullName -Raw -ErrorAction SilentlyContinue
        if (-not $content) { return }
        [regex]::Matches($content, $pattern) | ForEach-Object {
            ($_.Groups[1].Value -replace '\\', '/').Split('?')[0]
        }
    } |
    Sort-Object -Unique

# Always fetch core bundles used on every page
$paths += @(
    'assets/css/bootstrap.min.css',
    'sass/main.css',
    'assets/css/owl.carousel.css',
    'assets/css/owl.theme.default.css',
    'assets/css/aos.css',
    'fonts/font-awesome.min.css',
    'images/pflogo.png',
    'images/favicon.svg',
    'images/phone.svg',
    'images/whatsapp-icon.png',
    'uploads/performdigifavicon44.png'
)

$paths = $paths | Sort-Object -Unique
$ok = 0
$fail = 0

foreach ($rel in $paths) {
    if ($rel -match '\s') { continue }
    $dest = Join-Path $SiteRoot ($rel -replace '/', [IO.Path]::DirectorySeparatorChar)
    $dir = Split-Path $dest -Parent
    if (-not (Test-Path $dir)) {
        New-Item -ItemType Directory -Path $dir -Force | Out-Null
    }

    $url = "$BaseUrl/$rel"
    try {
        Invoke-WebRequest -Uri $url -OutFile $dest -UseBasicParsing -TimeoutSec 30 | Out-Null
        Write-Host "OK   $rel" -ForegroundColor Green
        $ok++
    } catch {
        Write-Host "FAIL $rel" -ForegroundColor Yellow
        $fail++
    }
}

Write-Host ""
Write-Host "Done: $ok downloaded, $fail failed." -ForegroundColor Cyan
