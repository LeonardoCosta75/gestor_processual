#!/usr/bin/env bash
# Gera o ícone do aplicativo usando as ferramentas do próprio macOS (sips e iconutil).
# Uso, na pasta do projeto:  ./tools/gerar-icone.sh
set -e
cd "$(dirname "$0")/.."
SRC="tools/icone.png"
APP="Gestor Processual.app"
SET="$(mktemp -d)/icone.iconset"
mkdir -p "$SET"
for s in 16 32 128 256 512; do
  sips -z $s $s "$SRC" --out "$SET/icon_${s}x${s}.png" >/dev/null
  sips -z $((s*2)) $((s*2)) "$SRC" --out "$SET/icon_${s}x${s}@2x.png" >/dev/null
done
iconutil -c icns "$SET" -o "$APP/Contents/Resources/icone.icns"
touch "$APP"
# renova o cache de ícones do Finder
killall Finder 2>/dev/null || true
echo "Ícone atualizado."
