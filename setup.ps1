Write-Host "=== UrbanLegendDB Setup Script ===" -ForegroundColor Cyan
Write-Host ""

Write-Host "Step 1: Installing Composer dependencies..." -ForegroundColor Yellow
composer install
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error installing Composer dependencies!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 2: Installing NPM dependencies..." -ForegroundColor Yellow
npm install
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error installing NPM dependencies!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 3: Creating .env file..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
    if (Test-Path ".env.example") {
        Copy-Item ".env.example" ".env"
        Write-Host ".env file created from .env.example" -ForegroundColor Green
    } else {
        Write-Host "Creating new .env file..." -ForegroundColor Yellow
        @"
APP_NAME="UrbanLegendDB"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbanlegenddb
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
"@ | Out-File -FilePath ".env" -Encoding utf8
        Write-Host ".env file created" -ForegroundColor Green
    }
} else {
    Write-Host ".env file already exists" -ForegroundColor Green
}

Write-Host ""
Write-Host "Step 4: Generating application key..." -ForegroundColor Yellow
php artisan key:generate
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error generating key!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 5: Creating storage link..." -ForegroundColor Yellow
php artisan storage:link
if ($LASTEXITCODE -ne 0) {
    Write-Host "Warning: Storage link creation failed (may already exist)" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Step 6: Building assets..." -ForegroundColor Yellow
npm run build
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error building assets!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "=== Setup Complete! ===" -ForegroundColor Green
Write-Host ""
Write-Host "IMPORTANT: Before running migrations, make sure:" -ForegroundColor Yellow
Write-Host "1. XAMPP MySQL is running" -ForegroundColor Yellow
Write-Host "2. Database 'urbanlegenddb' is created in phpMyAdmin" -ForegroundColor Yellow
Write-Host ""
Write-Host "Then run:" -ForegroundColor Cyan
Write-Host "  php artisan migrate --seed" -ForegroundColor White
Write-Host ""
Write-Host "Finally, start the server:" -ForegroundColor Cyan
Write-Host "  php artisan serve" -ForegroundColor White
Write-Host ""

