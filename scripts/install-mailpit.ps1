# Downloads Mailpit into tools/ for local email testing
$ErrorActionPreference = "Stop"
$Root = Split-Path $PSScriptRoot -Parent
$bin = Join-Path $Root "tools"
$zip = Join-Path $env:TEMP "mailpit.zip"
$url = "https://github.com/axllent/mailpit/releases/download/v1.22.3/mailpit-windows-amd64.zip"

New-Item -ItemType Directory -Force -Path $bin | Out-Null
Write-Host "Downloading Mailpit..." -ForegroundColor Cyan
Invoke-WebRequest -Uri $url -OutFile $zip -UseBasicParsing
Expand-Archive -Path $zip -DestinationPath $bin -Force
Remove-Item $zip -Force
Write-Host "Installed: $bin\mailpit.exe" -ForegroundColor Green
Write-Host "Start with: .\start-local.ps1" -ForegroundColor Green
