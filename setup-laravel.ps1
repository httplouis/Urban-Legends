# Laravel Setup Script
# Run this script to complete the Laravel installation

Write-Host "Setting up Laravel project..." -ForegroundColor Green

# Navigate to project directory
$projectPath = "C:\jolo\College\4th year - 1st sem\WEB\Finals"
Set-Location $projectPath

# Composer path
$composerPath = "C:\Users\Ryzen 5 5600G\composer.phar"

Write-Host "`n1. Cleaning vendor directory..." -ForegroundColor Yellow
if (Test-Path "vendor") {
    Remove-Item -Recurse -Force vendor
}

Write-Host "2. Installing dependencies..." -ForegroundColor Yellow
php $composerPath install --no-scripts

Write-Host "3. Generating autoload files..." -ForegroundColor Yellow
php $composerPath dump-autoload --no-scripts -o

Write-Host "4. Creating .env file if needed..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
    if (Test-Path ".env.example") {
        Copy-Item ".env.example" ".env"
        Write-Host "   .env file created from .env.example" -ForegroundColor Green
    }
}

Write-Host "5. Generating application key..." -ForegroundColor Yellow
php artisan key:generate

Write-Host "`nSetup complete! You can now run 'php artisan serve' to start the development server." -ForegroundColor Green

