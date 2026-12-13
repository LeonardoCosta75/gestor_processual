#!/usr/bin/env bash
# Duplo clique no Finder: abre o Terminal, inicia o sistema e abre o navegador.
cd "$(dirname "$0")" || exit 1
chmod +x iniciar.sh instalar.sh 2>/dev/null
if [ ! -f app-laravel/vendor/autoload.php ]; then
  echo "Primeira vez: instalando o sistema (precisa de internet)..."
  ./instalar.sh || { echo "A instalação falhou. Envie a mensagem acima para suporte."; read -r -p "Pressione Enter para fechar."; exit 1; }
fi
# abre o navegador quando o servidor responder (até 20 segundos)
( for i in $(seq 1 40); do
    if curl -s -o /dev/null http://127.0.0.1:8000/; then open "http://127.0.0.1:8000/"; exit 0; fi
    sleep 0.5
  done ) &
./iniciar.sh
echo
read -r -p "O sistema foi encerrado. Pressione Enter para fechar."
