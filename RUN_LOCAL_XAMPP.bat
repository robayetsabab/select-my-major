@echo off
setlocal
cd /d "%~dp0"
if exist "C:\xampp\php\php.exe" set "PATH=C:\xampp\php;%PATH%"
echo ===============================================
echo SELECT MY MAJOR - GROUP 05 LOCAL SETUP
echo ===============================================
where php >nul 2>nul || (echo PHP not found. Start XAMPP and add PHP to PATH.& pause & exit /b 1)
where composer >nul 2>nul || (echo Composer not found. Install Composer first.& pause & exit /b 1)
if not exist .env (
  copy .env.example .env >nul
  php artisan key:generate
)
echo [1/5] Installing PHP dependencies...
composer install
if errorlevel 1 goto failed
echo [2/5] Clearing cached configuration...
php artisan optimize:clear
if errorlevel 1 goto failed
echo [3/5] Running database migrations and seeders...
php artisan migrate --seed
if errorlevel 1 goto failed
where npm >nul 2>nul || (echo npm not found. Install Node.js first.& pause & exit /b 1)
echo [4/5] Installing frontend dependencies...
npm install
if errorlevel 1 goto failed
echo [5/5] Building frontend assets...
npm run build
if errorlevel 1 goto failed
echo.
echo Setup complete. Starting Laravel development server...
echo Open http://127.0.0.1:8000 in your browser.
php artisan serve
exit /b 0
:failed
echo.
echo Setup stopped because a command failed. Read the error above.
pause
exit /b 1
