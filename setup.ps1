# Run from the repo folder. PHP 8.2+, Composer and required PDO extensions must be installed.
$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot
composer install
if ($LASTEXITCODE) { exit 1 }
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite | Out-Null }
if (-not (Select-String -Path .env -Pattern "^APP_KEY=.+$" -Quiet)) { php artisan key:generate; if ($LASTEXITCODE) { exit 1 } }
php artisan migrate
if ($LASTEXITCODE) { exit 1 }
php artisan storage:link
Write-Host "Ready. For an administrator: php artisan tolet:admin. Start: php artisan serve"
