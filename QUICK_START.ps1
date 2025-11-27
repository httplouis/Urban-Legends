Write-Host "=== UrbanLegendDB Quick Start ===" -ForegroundColor Cyan
Write-Host ""

$composerPath = "C:\Users\Ryzen 5 5600G\composer.phar"

Write-Host "Step 1: Install Composer dependencies..." -ForegroundColor Yellow
php $composerPath install

Write-Host ""
Write-Host "Step 2: Install NPM dependencies..." -ForegroundColor Yellow
npm install

Write-Host ""
Write-Host "Step 3: Generate application key..." -ForegroundColor Yellow
php artisan key:generate

Write-Host ""
Write-Host "Step 4: Create storage link..." -ForegroundColor Yellow
php artisan storage:link

Write-Host ""
Write-Host "Step 5: Build assets..." -ForegroundColor Yellow
npm run build

Write-Host ""
Write-Host "=== IMPORTANT: Database Setup ===" -ForegroundColor Red
Write-Host "1. Start XAMPP MySQL" -ForegroundColor Yellow
Write-Host "2. Open phpMyAdmin (http://localhost/phpmyadmin)" -ForegroundColor Yellow
Write-Host "3. Create database: urbanlegenddb" -ForegroundColor Yellow
Write-Host ""
Write-Host "Then run:" -ForegroundColor Cyan
Write-Host "  php artisan migrate --seed" -ForegroundColor White
Write-Host ""
Write-Host "Finally, start server:" -ForegroundColor Cyan
Write-Host "  php artisan serve" -ForegroundColor White
Write-Host ""

