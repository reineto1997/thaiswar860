# Windows nativo x64 (experimental)

A compilação para Windows usa o toolchain MinGW-w64 do MSYS2 UCRT64 e não
requer WSL. Este servidor legado ainda não foi validado como release para
Windows; builds feitos a partir do código-fonte são experimentais. Não use um
executável sem validação como servidor de produção.

## Compilar a partir do código-fonte

Instale o MSYS2, abra o terminal **UCRT64** e instale as dependências:

```sh
pacman -Syu
pacman -S --needed base-devel mingw-w64-ucrt-x86_64-toolchain \
  mingw-w64-ucrt-x86_64-boost mingw-w64-ucrt-x86_64-gmp \
  mingw-w64-ucrt-x86_64-lua51 mingw-w64-ucrt-x86_64-libxml2 \
  mingw-w64-ucrt-x86_64-sqlite3 \
  mingw-w64-ucrt-x86_64-mariadb-connector-c \
  mingw-w64-ucrt-x86_64-pkgconf
```

A partir da raiz do repositório, compile o servidor de console:

```sh
cd thaiswar_860_bots_working/sources_debian_10/dev-cpp
make -f Makefile.win check-dependencies
make -f Makefile.win -j2
```

O executável será criado em `build/theforgottenserver.exe`. O Makefile do
Windows compila os drivers MySQL e SQLite e ativa os recursos de guerra.
`__EXCEPTION_TRACER__` fica desativado intencionalmente: o projeto antigo do
Dev-C++ ativava um handler de exceções em assembly x86 de 32 bits, incompatível
com x64. O cliente Tibia não está incluído nem é necessário para executar o
processo do servidor.

## Configuração do MariaDB/MySQL

O servidor usa a API C do MySQL por meio do MariaDB Connector/C. Um release
portátil precisa incluir as DLLs de runtime necessárias do Connector/C; elas
são apenas a biblioteca cliente. Instale e execute separadamente um **servidor**
MariaDB ou MySQL compatível. MariaDB é recomendado para este código legado.
A conexão usa host, usuário, senha, banco e porta da configuração
(`mysql_real_connect`); o servidor não configura TLS nem seleciona um plugin
de autenticação MySQL.

Crie um banco e usuário exclusivos no cliente administrativo do MariaDB/MySQL.
Troque a senha de exemplo por uma senha forte e privada:

```sql
CREATE DATABASE warots CHARACTER SET latin1;
CREATE USER 'warots'@'localhost' IDENTIFIED BY 'replace-with-a-private-password';
GRANT ALL PRIVILEGES ON warots.* TO 'warots'@'localhost';
FLUSH PRIVILEGES;
```

Importe o schema incluído usando a conta `warots`. No Prompt de Comando, a
partir da pasta extraída do servidor (com o diretório `bin` do MariaDB em
`PATH`):

```bat
mariadb.exe -u warots -p warots < schemas\warots_with_bots_and_items.sql
```

Edite `config.lua` e configure `sqlType = "mysql"`, `sqlHost = "127.0.0.1"`,
`sqlPort = 3306`, `sqlUser = "warots"`, `sqlPass` com a senha escolhida e
`sqlDatabase = "warots"`. A configuração portátil usa uma senha provisória;
ela precisa ser trocada antes de iniciar o servidor. Mantenha o banco ligado
ao localhost, a menos que acesso remoto seja realmente necessário. Nunca
publique a senha nem exponha este servidor legado diretamente à internet.

Depois de extrair um ZIP portátil validado, inicie o servidor na pasta raiz
para que os caminhos relativos `data/` e `config.lua` sejam resolvidos
corretamente:

```powershell
.\bin\theforgottenserver.exe
```

Libere as portas de login/jogo (7171/7172) no Firewall do Windows somente se
jogadores remotos precisarem se conectar. O pacote contém os dados e a
configuração do servidor, não o cliente Tibia.
