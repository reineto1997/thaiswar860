# ThaisWar 8.6

Repositório do servidor The Forgotten Server com scripts de guerra/bots e do
site Gesior 2012. O código é legado; o CI valida a compilação, a sintaxe dos
scripts e a estrutura XML, mas não substitui testes com banco de dados nem uma
revisão de segurança antes de abrir o servidor ao público.

## Compilar no Debian/Ubuntu

O build de referência é `thaiswar_860_bots_working/sources_debian_10`. A cópia
Debian 9 usa um cabeçalho Boost removido em versões atuais e não é a variante
compilada pelo CI. A Action compila em um container Debian 10 para manter o
binário compatível com essa geração do sistema; o Debian 10 está fora de
suporte de segurança.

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

## Site

O site está em `thaiswar_bots_www_files/`. Ele precisa de PHP com PDO MySQL e
de um servidor web configurado; ajuste `config/config.php` e o caminho do
servidor para a instalação. O CI faz lint PHP, mas não inicia o site porque
isso depende de um banco de dados configurado.

## CI e releases

Pull requests e atualizações em `main` compilam o servidor e verificam PHP,
Lua e XML. Para publicar os pacotes Linux do servidor e do site, envie uma tag
no formato `v*` (por exemplo, `v0.1.0`); a Action cria o release depois que o
build passa.
