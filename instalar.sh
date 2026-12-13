#!/usr/bin/env bash
# Instala o Gestor processual nesta máquina (Linux/macOS). Precisa de PHP 8.2+ e Composer.
set -e
cd "$(dirname "$0")"

command -v php >/dev/null || { echo "PHP não encontrado. Instale o PHP 8.2 ou superior."; exit 1; }
command -v composer >/dev/null || { echo "Composer não encontrado. Veja https://getcomposer.org"; exit 1; }

if [ ! -d app-laravel ]; then
  echo ">> Baixando o Laravel (precisa de internet nesta etapa)..."
  composer create-project laravel/laravel app-laravel --no-interaction
fi

echo ">> Copiando os arquivos do sistema para o Laravel..."
# Remove restos da primeira versão simplificada, se existirem
rm -rf app-laravel/app/Support app-laravel/config/sindicancia.php \
  app-laravel/app/Models/{Om,Pessoa,Sindicancia,Anexo}.php \
  app-laravel/app/Http/Controllers/{Anexo,Om,Pessoa,Sindicancia}Controller.php \
  app-laravel/resources/views/{layouts,oms,pessoas,sindicancias} \
  app-laravel/database/migrations/2026_12_13_000001_cria_tabelas_sindicancia.php
cp -R overlay/. app-laravel/
cd app-laravel

grep -q '^APP_TIMEZONE=' .env && sed -i.bak 's#^APP_TIMEZONE=.*#APP_TIMEZONE=America/Sao_Paulo#' .env || echo 'APP_TIMEZONE=America/Sao_Paulo' >> .env
grep -q '^APP_LOCALE=' .env && sed -i.bak 's#^APP_LOCALE=.*#APP_LOCALE=pt_BR#' .env || echo 'APP_LOCALE=pt_BR' >> .env
rm -f .env.bak

echo ">> Criando o banco local (SQLite) e as tabelas..."
touch database/database.sqlite
php artisan migrate --force

echo
echo "Pronto. Para abrir o sistema:  ./iniciar.sh   e acesse http://127.0.0.1:8000"
