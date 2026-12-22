# Run from the repo folder. Creates the full project in ..\tolet-app
$src = $PSScriptRoot
$app = Join-Path (Split-Path $src) "tolet-app"
if (Test-Path $app) { Write-Error "tolet-app already exists"; exit 1 }
composer create-project laravel/laravel $app; if ($LASTEXITCODE) { exit 1 }
Set-Location $app
composer require filament/filament:"~5.0"; if ($LASTEXITCODE) { exit 1 }
php artisan filament:install --panels
foreach ($d in "app","config","database","resources","routes") { Copy-Item "$src\$d\*" "$app\$d" -Recurse -Force }
Copy-Item "$src\README.md","$src\setup.ps1" $app -Force
Copy-Item "$src\.git" $app -Recurse -Force
php artisan storage:link
Write-Host "Done. Continue with the README steps in: $app"
