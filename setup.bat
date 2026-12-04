@echo off
cd /d "%~dp0"
where php >nul 2>&1 || (echo PHP is not in PATH & exit /b 1)
where composer >nul 2>&1 || (echo Composer is not in PATH & exit /b 1)
php -r "if(version_compare(PHP_VERSION, '8.4.1', 'lt') || !extension_loaded('pdo_sqlite') || !extension_loaded('mbstring') || !extension_loaded('dom')) {fwrite(STDERR, 'PHP 8.4.1+, pdo_sqlite, mbstring and dom required.'); exit(1);}" || exit /b 1
if not exist .env copy .env.example .env
if not exist database\database.sqlite type nul > database\database.sqlite
call composer install || exit /b 1
findstr /b /c:"APP_KEY=base64:" .env >nul || php artisan key:generate || exit /b 1
php artisan migrate --force || exit /b 1
php artisan db:seed || exit /b 1
php artisan optimize:clear || exit /b 1
echo Setup complete. Run php artisan serve.
