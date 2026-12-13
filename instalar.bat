@echo off
rem Instala o Gestor processual (Windows). Precisa de PHP 8.2+ e Composer no PATH.
cd /d "%~dp0"
where php >nul 2>nul || (echo PHP nao encontrado. & exit /b 1)
where composer >nul 2>nul || (echo Composer nao encontrado. & exit /b 1)
if not exist app-laravel composer create-project laravel/laravel app-laravel --no-interaction
if exist app-laravel\app\Support rmdir /S /Q app-laravel\app\Support
if exist app-laravel\config\sindicancia.php del app-laravel\config\sindicancia.php
for %%F in (Om Pessoa Sindicancia Anexo) do if exist app-laravel\app\Models\%%F.php del app-laravel\app\Models\%%F.php
for %%F in (Anexo Om Pessoa Sindicancia) do if exist app-laravel\app\Http\Controllers\%%FController.php del app-laravel\app\Http\Controllers\%%FController.php
for %%D in (layouts oms pessoas sindicancias) do if exist app-laravel\resources\views\%%D rmdir /S /Q app-laravel\resources\views\%%D
if exist app-laravel\database\migrations\2026_12_13_000001_cria_tabelas_sindicancia.php del app-laravel\database\migrations\2026_12_13_000001_cria_tabelas_sindicancia.php
xcopy /E /I /Y overlay app-laravel >nul
cd app-laravel
findstr /b "APP_TIMEZONE=" .env >nul || echo APP_TIMEZONE=America/Sao_Paulo>>.env
findstr /b "APP_LOCALE=" .env >nul || echo APP_LOCALE=pt_BR>>.env
type nul >> database\database.sqlite
php artisan migrate --force
echo.
echo Pronto. Execute iniciar.bat e acesse http://127.0.0.1:8000
