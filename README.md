# ThaisWar 8.6

Servidor privado Tibia 8.6 baseado no The Forgotten Server 0.3.5, com mapa,
scripts de guerra/bots e site Gesior 2012.

| Componente | Detalhes |
| --- | --- |
| Cliente/protocolo | Tibia 8.6 |
| Servidor | The Forgotten Server 0.3.5, fonte Debian 10 |
| Banco | MariaDB/MySQL |
| Site | Gesior 2012 em `thaiswar_bots_www_files/` |
| Portas do jogo | 7171 (login), 7172 (game) |

O código e o site são legados. O CI confirma compilação e sintaxe; não substitui
teste integrado com banco nem auditoria de segurança. Debian 10 está fora de
suporte de segurança.

## Compilar no Debian/Ubuntu

O build de referência é `thaiswar_860_bots_working/sources_debian_10`. A cópia
Debian 9 usa um cabeçalho Boost removido em versões atuais e não é a variante
compilada pelo CI. A Action compila em um container Debian 10 para manter o
binário compatível com essa geração do sistema.

Instale `autoconf`, `automake`, `build-essential`, `libboost-all-dev`,
`libgmp-dev`, `liblua5.1-0-dev`, `libmariadb-dev`,
`libmariadb-dev-compat`, `libxml2-dev` e `pkg-config`. Em seguida:

```sh
cd thaiswar_860_bots_working/sources_debian_10
autoreconf --force --install
bash configure --enable-mysql --enable-warsystem-conf
make -j2 CXXFLAGS="-std=gnu++11 -O2 -pthread"
```

Antes de executar, configure IP, portas e acesso ao banco em
`thaiswar_860_bots_working/config.lua`. Use uma conta MySQL/MariaDB própria para
o servidor, nunca o usuário `root`; substitua a senha `CHANGE_ME` e mantenha
credenciais reais fora do Git. Os dados/schema do banco precisam ser
inicializados separadamente.

## Instalar no WSL e jogar pelo Windows

Recomendado: WSL 2 com Ubuntu 22.04/24.04 e um usuário com `sudo`. Clone o
repositório dentro do Linux (por exemplo, em `~/thaiswar860`, não em `/mnt/c`,
para evitar builds lentos):

```sh
git clone https://github.com/gurbasch/thaiswar860.git ~/thaiswar860
cd ~/thaiswar860
bash scripts/install-wsl.sh
```

O instalador instala as dependências do servidor, MariaDB e PHP, compila o
servidor, cria um usuário de banco local com senha aleatória e prepara cópias
locais em `.wsl/`. Ele não sobrescreve uma base existente. O dump inicial
incluído contém dados antigos de teste: use essa instalação somente em WSL/local,
nunca como banco de produção público.

Em um terminal WSL, inicie o jogo:

```sh
bash scripts/start-wsl.sh server
```

Instale separadamente um cliente Tibia 8.6 compatível no Windows e conecte a
`127.0.0.1`, porta `7171` (o jogo usa `7172`). Para abrir o site local e criar
uma conta/personagem, use outro terminal WSL:

```sh
bash scripts/start-wsl.sh site
```

Depois abra `http://localhost:8080` no Windows. O site antigo é apenas para
teste local; não o exponha à internet. Pare cada processo com `Ctrl+C`.

## Site

O site está em `thaiswar_bots_www_files/`. Ele precisa de PHP com PDO MySQL e
de um servidor web configurado; ajuste `config/config.php` e o caminho do
servidor para a instalação. O instalador WSL prepara uma cópia local dessa
configuração. O CI faz lint PHP, mas não valida o funcionamento integrado do
site com banco de dados.

## CI e releases

Pull requests e atualizações em `main` compilam o servidor e verificam PHP,
Lua e XML. Para publicar os pacotes Linux do servidor e do site, envie uma tag
no formato `v*` (por exemplo, `v0.1.0`); a Action cria o release depois que o
build passa.
