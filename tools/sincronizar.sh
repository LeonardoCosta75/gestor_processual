#!/usr/bin/env bash
# Converte o protótipo (fonte/sindicancia-teste.html) na versão servida pelo Laravel.
# Rode depois de editar o protótipo:  ./tools/sincronizar.sh
set -e
cd "$(dirname "$0")/.."
python3 tools/transforma.py fonte/sindicancia-teste.html fonte/prototipo.html
cp fonte/prototipo.html overlay/resources/app/prototipo.html
echo "OK: fonte/prototipo.html e overlay/resources/app/prototipo.html atualizados."
