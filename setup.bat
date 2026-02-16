@echo off
echo ========================================
echo FB-TG Bot Dashboard - Quick Setup
echo ========================================
echo.

echo [1/7] Checking PHP...
php -v
if %errorlevel% neq 0 (
    echo ERROR: PHP not found!
    pause
    exit /b 1
)
echo.

echo [2/6] Creating required directories...
if not exist bootstrap\cache mkdir bootstrap\cache
if not exist storage\app mkdir storage\app
if not exist storage\app\public mkdir storage\app\public
if not exist storage\framework mkdir storage\framework
if not exist storage\framework\cache mkdir storage\framework\cache
if not exist storage\framework\cache\data mkdir storage\framework\cache\data
if not exist storage\framework\sessions mkdir storage\framework\sessions
if not exist storage\framework\testing mkdir storage\framework\testing
if not exist storage\framework\views mkdir storage\framework\views
if not exist storage\logs mkdir storage\logs
echo Directories created
echo.

echo [3/6] Installing Composer dependencies...
call composer install
if %errorlevel% neq 0 (
    echo ERROR: Composer install failed!
    pause
    exit /b 1
)
echo.

echo [4/6] Copying environment file...
if not exist .env (
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists
)
echo.

echo [5/6] Generating application key...
php artisan key:generate
echo.

echo [6/6] Setup complete!
echo.
echo ========================================
echo NEXT STEPS:
echo ========================================
echo 1. Create MySQL database: fbtgbot
echo 2. Edit .env file with your credentials
echo 3. Run: php artisan migrate
echo 4. Start: php -S localhost:8000 -t public
echo ========================================
echo.
pause
