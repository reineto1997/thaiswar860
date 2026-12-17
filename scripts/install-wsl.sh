#!/usr/bin/env bash
set -Eeuo pipefail

usage() {
  echo "Uso: bash scripts/install-wsl.sh"
  echo "Instala dependências, compila o servidor e prepara a base local no WSL."
}

if [[ "${1:-}" == "--help" ]]; then
  usage
  exit 0
fi

if [[ ! -r /proc/sys/kernel/osrelease ]] ||
  ! grep -qiE 'microsoft|wsl' /proc/sys/kernel/osrelease; then
  echo "Erro: execute este script dentro de uma distribuição WSL." >&2
  exit 1
fi

if [[ ! -r /etc/os-release ]] || ! command -v apt-get >/dev/null 2>&1; then
  echo "Erro: use Ubuntu 22.04/24.04 ou Debian 12+ no WSL." >&2
  exit 1
fi

source /etc/os-release
major_version="${VERSION_ID%%.*}"
if ! [[ "$major_version" =~ ^[0-9]+$ ]]; then
  echo "Erro: não foi possível identificar a versão da distribuição." >&2
  exit 1
fi

case "$ID" in
  ubuntu)
    if (( major_version < 22 )); then
      echo "Erro: esta instalação requer Ubuntu 22.04 ou mais recente." >&2
      exit 1
    fi
    ;;
  debian)
    if (( major_version < 12 )); then
      echo "Erro: esta instalação requer Debian 12 ou mais recente." >&2
      exit 1
    fi
    ;;
  *)
    echo "Erro: distribuição não suportada: $ID. Use Ubuntu 22.04/24.04 ou Debian 12+." >&2
    exit 1
    ;;
esac

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_DIR="$(cd -- "$SCRIPT_DIR/.." && pwd)"
SOURCE_DIR="$PROJECT_DIR/thaiswar_860_bots_working/sources_debian_10"
SCHEMA_FILE="$PROJECT_DIR/thaiswar_860_bots_working/schemas/warots_with_bots_and_items.sql"
RUNTIME_DIR="$PROJECT_DIR/.wsl"
SERVER_DIR="$RUNTIME_DIR/server"
WEBSITE_DIR="$RUNTIME_DIR/website"
DB_NAME="warots"
DB_USER="warots"
DB_PASSWORD_FILE="$RUNTIME_DIR/mariadb-password"

if [[ ! -f "$SOURCE_DIR/configure.ac" || ! -f "$SCHEMA_FILE" ]]; then
  echo "Erro: execute a partir do repositório completo; faltam fontes ou schema." >&2
  exit 1
fi

if ! command -v sudo >/dev/null 2>&1; then
  echo "Erro: sudo não encontrado. Execute com um usuário WSL autorizado a usar sudo." >&2
  exit 1
fi

if [[ "$PROJECT_DIR" == /mnt/* ]]; then
  echo "Aviso: o repositório está em /mnt; builds no filesystem Linux do WSL são mais rápidos."
fi

sudo -v
sudo apt-get update
sudo apt-get install -y \
  autoconf automake build-essential \
  libboost-all-dev libgmp-dev liblua5.1-0-dev \
  libmariadb-dev libmariadb-dev-compat libxml2-dev pkg-config \
  mariadb-client mariadb-server openssl python3 rsync \
  php-cli php-curl php-gd php-mbstring php-mysql php-xml

echo "Compilando o servidor..."
(
  cd "$SOURCE_DIR"
  autoreconf --force --install
  bash configure --enable-mysql --enable-warsystem-conf
  make -j2 CXXFLAGS="-std=gnu++11 -O2 -pthread"
)

if [[ ! -x "$SOURCE_DIR/theforgottenserver" ]]; then
  echo "Erro: a compilação terminou sem gerar o executável do servidor." >&2
  exit 1
fi

mkdir -p "$SERVER_DIR" "$WEBSITE_DIR"
chmod 700 "$RUNTIME_DIR"
install -m 755 "$SOURCE_DIR/theforgottenserver" "$SERVER_DIR/theforgottenserver"

if [[ ! -f "$SERVER_DIR/config.lua" ]]; then
  install -m 600 "$PROJECT_DIR/thaiswar_860_bots_working/config.lua" "$SERVER_DIR/config.lua"
fi

if [[ ! -d "$SERVER_DIR/data" ]]; then
  rsync -a --exclude='/logs/***' --exclude='*.s3db' \
    "$PROJECT_DIR/thaiswar_860_bots_working/data/" "$SERVER_DIR/data/"
fi

if [[ ! -d "$SERVER_DIR/mods" ]]; then
  rsync -a "$PROJECT_DIR/thaiswar_860_bots_working/mods/" "$SERVER_DIR/mods/"
fi

if [[ ! -f "$WEBSITE_DIR/index.php" ]]; then
  rsync -a \
    --exclude='/cache/DONT_EDIT_*.txt' \
    --exclude='/cache/*.log' \
    "$PROJECT_DIR/thaiswar_bots_www_files/" "$WEBSITE_DIR/"
fi

if [[ ! -s "$DB_PASSWORD_FILE" ]]; then
  openssl rand -hex 24 >"$DB_PASSWORD_FILE"
fi
chmod 600 "$DB_PASSWORD_FILE"
DB_PASSWORD="$(<"$DB_PASSWORD_FILE")"

echo "Iniciando MariaDB..."
sudo service mariadb start

sudo mariadb <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\`;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
ALTER USER '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
SQL

EXPECTED_TABLES="$(grep -c '^CREATE TABLE IF NOT EXISTS' "$SCHEMA_FILE")"
TABLE_COUNT="$(sudo mariadb --batch --skip-column-names \
  --execute="SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$DB_NAME'")"

if (( TABLE_COUNT == 0 )); then
  echo "Inicializando MariaDB com o dump original (uso local/WSL somente)..."
  sudo mariadb "$DB_NAME" <"$SCHEMA_FILE"
elif (( TABLE_COUNT < EXPECTED_TABLES )); then
  echo "Erro: o banco '$DB_NAME' parece parcialmente inicializado ($TABLE_COUNT/$EXPECTED_TABLES tabelas)." >&2
  echo "O instalador não vai apagar nem sobrescrever esse banco." >&2
  exit 1
else
  echo "Banco '$DB_NAME' já contém $TABLE_COUNT tabelas; mantive os dados existentes."
fi

python3 - "$SERVER_DIR/config.lua" "$WEBSITE_DIR/config/config.php" "$DB_PASSWORD" "$SERVER_DIR" <<'PY'
from pathlib import Path
import re
import sys

server_config = Path(sys.argv[1])
website_config = Path(sys.argv[2])
password = sys.argv[3]
server_dir = sys.argv[4].replace("\\", "\\\\").replace("'", "\\'")

def replace_once(path, pattern, replacement, description):
    content = path.read_text()
    updated, count = re.subn(pattern, replacement, content, count=1, flags=re.MULTILINE)
    if count != 1:
        raise SystemExit(f"Erro: não encontrei exatamente uma configuração {description} em {path}.")
    path.write_text(updated)

for key, value in (
    ("sqlType", "mysql"),
    ("sqlHost", "localhost"),
    ("sqlUser", "warots"),
    ("sqlPass", password),
    ("sqlDatabase", "warots"),
    ("ip", "127.0.0.1"),
):
    replace_once(
        server_config,
        rf"^[ \t]*{key}[ \t]*=[ \t]*.*$",
        f'\t{key} = "{value}"',
        key,
    )

replace_once(
    website_config,
    r"^[ \t]*\$config\['site'\]\['serverPath'\][ \t]*=.*$",
    f"$config['site']['serverPath'] = '{server_dir}/';",
    "serverPath do site",
)
replace_once(
    website_config,
    r"^[ \t]*\$config\['site'\]\['shop_system'\][ \t]*=.*$",
    "$config['site']['shop_system'] = false;",
    "shop_system do site",
)
PY

chmod 600 "$SERVER_DIR/config.lua"
echo
echo "Instalação concluída."
echo "Servidor: bash scripts/start-wsl.sh server"
echo "Site local: bash scripts/start-wsl.sh site  (http://localhost:8080)"
echo "Senha do banco salva em .wsl/mariadb-password; não compartilhe esse arquivo."
echo "A senha do schema é de uso local. Não exponha este dump ou o site à internet."
