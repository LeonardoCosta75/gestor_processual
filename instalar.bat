@echo off
rem Instala o Gestor processual (Windows). Precisa de PHP 8.2+ e Composer no PATH.
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP nao encontrado. & exit /b 1)
where composer >nul 2>nul || (echo Composer nao encontrado. & exit /b 1)
if not exist app-laravel composer create-project laravel/laravel app-laravel --no-interaction
xcopy /E /I /Y overlay app-laravel >nul
cd app-laravel
findstr /b "APP_TIMEZONE=" .env >nul || echo APP_TIMEZONE=America/Sao_Paulo>>.env
findstr /b "APP_LOCALE=" .env >nul || echo APP_LOCALE=pt_BR>>.env
type nul >> database\database.sqlite
php artisan migrate --force
php artisan db:seed --force
echo.
echo Pronto. Execute iniciar.bat e acesse http://127.0.0.1:8000
