@echo off
set RAIZ=%~dp0
cd /d "%RAIZ%app-laravel" || (echo Rode instalar.bat primeiro. & exit /b 1)
if not exist vendor\autoload.php (echo Laravel nao instalado. Rode instalar.bat primeiro. & exit /b 1)
xcopy /E /I /Y "%RAIZ%overlay" "%RAIZ%app-laravel" >nul
php artisan migrate --force >nul 2>&1
cd public
set ROUTER=..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
if not exist "%ROUTER%" set ROUTER=index.php
echo Gestor processual em http://127.0.0.1:8000  (Ctrl+C para parar)
php -d upload_max_filesize=512M -d post_max_size=520M -d memory_limit=1G -d max_execution_time=300 -S 127.0.0.1:8000 %ROUTER%
