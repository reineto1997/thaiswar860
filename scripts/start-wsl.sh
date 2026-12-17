#!/usr/bin/env bash
set -Eeuo pipefail

MODE="${1:-server}"
SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(cd -- "$SCRIPT_DIR/.." && pwd)"
RUNTIME_DIR="$PROJECT_DIR/.wsl"
SERVER_DIR="$RUNTIME_DIR/server"
WEBSITE_DIR="$RUNTIME_DIR/website"

if [[ "$MODE" == "--help" || "$MODE" == "-h" ]]; then
  echo "Uso: bash scripts/start-wsl.sh [server|site]"
  echo "server: inicia Tibia na porta 7171/7172."
  echo "site: inicia o site local em http://localhost:8080."
  exit 0
fi

if [[ ! -r /proc/sys/kernel/osrelease ]] ||
  ! grep -qiE 'microsoft|wsl' /proc/sys/kernel/osrelease; then
  echo "Erro: execute este script dentro do WSL." >&2
  exit 1
fi

if [[ ! -x "$SERVER_DIR/theforgottenserver" || ! -f "$SERVER_DIR/config.lua" ]]; then
  echo "Erro: instalação WSL ausente. Execute primeiro: bash scripts/install-wsl.sh" >&2
  exit 1
fi

if ! command -v sudo >/dev/null 2>&1; then
  echo "Erro: sudo não encontrado. Execute com um usuário WSL autorizado a usar sudo." >&2
  exit 1
fi

sudo service mariadb start

case "$MODE" in
  server)
    cd "$SERVER_DIR"
    exec ./theforgottenserver
    ;;
  site)
    if ! command -v php >/dev/null 2>&1 || [[ ! -f "$WEBSITE_DIR/index.php" ]]; then
      echo "Erro: site ou PHP não encontrado. Execute primeiro o instalador WSL." >&2
      exit 1
    fi
    cd "$WEBSITE_DIR"
    exec php -S 127.0.0.1:8080 -t .
    ;;
  *)
    echo "Modo inválido: $MODE (use server ou site)." >&2
    exit 2
    ;;
esac
