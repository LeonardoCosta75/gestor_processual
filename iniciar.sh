#!/usr/bin/env bash
# Inicia o sistema em http://127.0.0.1:8000 (só esta máquina acessa).
RAIZ="$(cd "$(dirname "$0")" && pwd)"
cd "$RAIZ/app-laravel" || { echo "Rode ./instalar.sh primeiro."; exit 1; }
[ -f vendor/autoload.php ] || { echo "Laravel não instalado. Rode ./instalar.sh primeiro."; exit 1; }
# Copia as atualizações do projeto (git pull) para o sistema instalado
cp -R "$RAIZ/overlay/." "$RAIZ/app-laravel/"
php artisan migrate --force >/dev/null 2>&1
# O roteador do Laravel espera ser executado de dentro da pasta public (igual ao "php artisan serve").
cd public
ROUTER=../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
[ -f "$ROUTER" ] || ROUTER=index.php
export PHP_CLI_SERVER_WORKERS=4
echo "Gestor processual em http://127.0.0.1:8000  (Ctrl+C para parar)"
exec php -d upload_max_filesize=512M -d post_max_size=520M -d memory_limit=1G -d max_execution_time=300 \
  -S 127.0.0.1:8000 "$ROUTER"
