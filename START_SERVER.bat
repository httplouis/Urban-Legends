@echo off
echo Starting UrbanLegendDB Server...
echo.
echo Server will run on: http://localhost:8000
echo Press Ctrl+C to stop the server
echo.
php -S localhost:8000 -t public
pause

