# ThaisWar 8.6

Este repositório contém um servidor privado para o protocolo Tibia 8.6, o mapa,
os scripts de jogo e um site antigo para criar contas. Ele **não inclui o
cliente do jogo**. Se você só quer testar no Windows, siga o guia de WSL abaixo;
é o caminho mais simples e automatizado.

| Componente | Detalhes |
| --- | --- |
| Cliente/protocolo | Tibia 8.6 |
| Servidor | The Forgotten Server 0.3.5, fonte Debian 10 |
| Banco | MariaDB/MySQL |
| Site | Gesior 2012 em `thaiswar_bots_www_files/` |
| Portas do jogo | 7171 (login), 7172 (game) |

O código e o site são antigos. A compilação e os testes automáticos não
significam que seja seguro abrir o servidor para a internet. Use-o localmente
para testes. Debian 10, usado para compilar a versão antiga do servidor, está
fora de suporte de segurança.

## Sistema recomendado

**Linux instalado no notebook:** recomendo Ubuntu 24.04 LTS. Debian 12 também
é uma alternativa estável. A instalação no Linux nativo exige configuração
manual; este repositório ainda não tem um instalador automático para ela.

**Windows:** use WSL 2 com Ubuntu 24.04. O instalador deste projeto automatiza
as dependências, a compilação, o banco de dados e o site local.

## Windows: instalar e iniciar pelo WSL

1. Abra o **PowerShell como Administrador** e instale o WSL com Ubuntu:

   ```powershell
   wsl --install -d Ubuntu-24.04
   ```

   Reinicie o Windows se for solicitado. Na primeira abertura do Ubuntu, crie
   um usuário e uma senha para o Linux. Ao digitar a senha no terminal, os
   caracteres não aparecem; isso é normal.

2. No aplicativo **Ubuntu** (não no PowerShell), instale o Git, baixe o projeto
   e execute o instalador:

   ```sh
   sudo apt update
   sudo apt install -y git
   git clone https://github.com/gurbasch/thaiswar860.git ~/thaiswar860
   cd ~/thaiswar860
   bash scripts/install-wsl.sh
   ```

   A instalação pode levar alguns minutos. Mantenha o projeto em `~/thaiswar860`
   dentro do Linux, e não em `/mnt/c`, para evitar uma compilação muito lenta.
   O script aceita WSL 2 com Ubuntu 22.04+ ou Debian 12+ e um usuário com
   `sudo`; Ubuntu 24.04 é a opção recomendada.

3. Abra **dois terminais Ubuntu**. No primeiro, inicie o servidor e deixe essa
   janela aberta:

   ```sh
   cd ~/thaiswar860
   bash scripts/start-wsl.sh server
   ```

4. No segundo terminal, inicie o site:

   ```sh
   cd ~/thaiswar860
   bash scripts/start-wsl.sh site
   ```

   No Windows, abra <http://localhost:8080> para acessar o site e criar uma
   conta/personagem.

5. Use um cliente Tibia 8.6 compatível que você tenha obtido legalmente. O
   cliente não vem com este projeto e pode exigir uma ferramenta de configuração
   de IP compatível. Configure a conexão para `127.0.0.1`, porta `7171`; a porta
   de jogo é `7172`.

Para parar o servidor ou o site, volte ao terminal correspondente e pressione
`Ctrl+C`. Os scripts iniciam o MariaDB automaticamente quando necessário.

### O que o instalador faz

O script instala as ferramentas de compilação, MariaDB e PHP, compila o
servidor, importa o banco inicial e cria uma senha local aleatória. Os arquivos
gerados e a senha ficam em `.wsl/`, pasta ignorada pelo Git. Um banco que já
contenha dados não é apagado nem substituído.

O dump inicial contém contas antigas de teste e dados de exemplo. Use essa
instalação apenas localmente; não reutilize os dados ou senhas em outro servidor
e não publique o site ou as portas do jogo na internet.

Na página **Who is Online**, os personagens controlados pelos scripts aparecem
em uma contagem separada e não são misturados à lista de jogadores humanos. O
quadro **Best Fraggers Online** também mostra apenas personagens humanos. Isso
altera somente a apresentação do site; a contagem do protocolo do servidor não
é mascarada.

### Problemas comuns

- **`Permission denied` ou erro do `sudo`:** execute os comandos no Ubuntu/WSL
  com o usuário criado na primeira inicialização, não no PowerShell.
- **Compilação muito lenta:** confirme que o repositório está em `~/thaiswar860`,
  e não em `/mnt/c`.
- **Porta já em uso:** feche outro servidor/site local que esteja usando as
  portas `7171`, `7172` ou `8080`, e tente novamente.
- **O site não abre:** confirme que `bash scripts/start-wsl.sh site` continua
  rodando no segundo terminal e acesse exatamente `http://localhost:8080`.
- **O servidor não conecta:** confirme que o terminal do servidor continua
  aberto e que o cliente está configurado para `127.0.0.1` na porta `7171`.

## Instalação manual no Linux (avançado)

Esta parte é para quem já sabe configurar serviços Linux e MariaDB. O projeto
não tem instalador automático para Linux nativo. Recomendamos Ubuntu 24.04 LTS;
Debian 12 também é compatível com as dependências abaixo.

O build de referência é `thaiswar_860_bots_working/sources_debian_10`. A cópia
Debian 9 usa um cabeçalho Boost removido em versões atuais e não é a variante
compilada pela CI. A CI compila em um container Debian 10 para manter
compatibilidade com essa geração antiga do servidor.

Instale as dependências:

```sh
sudo apt update
sudo apt install -y autoconf automake build-essential libboost-all-dev \
  libgmp-dev liblua5.1-0-dev libmariadb-dev libmariadb-dev-compat \
  libxml2-dev pkg-config
```

Compile o servidor:

```sh
cd thaiswar_860_bots_working/sources_debian_10
autoreconf --force --install
bash configure --enable-mysql --enable-warsystem-conf
make -j2 CXXFLAGS="-std=gnu++11 -O2 -pthread"
```

Antes de iniciar o servidor, ainda é necessário preparar uma pasta de execução
com o executável, `config.lua`, os diretórios `data/` e `mods/`, configurar um
usuário MariaDB próprio e importar
`thaiswar_860_bots_working/schemas/warots_with_bots_and_items.sql`. Não use
`root` nem mantenha a senha `CHANGE_ME`. O site em
`thaiswar_bots_www_files/` também exige PHP com PDO MySQL e configuração manual.

## CI e releases

Pull requests e atualizações em `main` compilam o servidor, verificam PHP, Lua
e XML, rejeitam credenciais de banco inseguras e testam a importação do schema
MariaDB e o acesso PDO. Para publicar os pacotes Linux do servidor e do site,
envie uma tag no formato `v*` (por exemplo, `v0.1.0`); a Action cria o release
depois que as verificações passam.
