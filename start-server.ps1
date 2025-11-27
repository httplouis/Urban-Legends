Write-Host "Starting UrbanLegendDB Server..." -ForegroundColor Cyan
Write-Host ""

$port = 8000
Write-Host "Server will run on: http://localhost:$port" -ForegroundColor Green
Write-Host "Press Ctrl+C to stop the server" -ForegroundColor Yellow
Write-Host ""

php -S localhost:$port -t public

