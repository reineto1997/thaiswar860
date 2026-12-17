# ThaisWar 8.6

Este repositório contém um servidor privado para o protocolo Tibia 8.6, o mapa,
os scripts de jogo e um site antigo para criar contas. Ele **não inclui o
cliente do jogo**. Para uma instalação testada no Windows, siga o guia de WSL
abaixo. A compilação nativa x64 ainda é experimental; consulte
[`docs/windows-installation.md`](docs/windows-installation.md) e não use um build
sem validação como servidor de produção.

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

**Windows nativo x64 (experimental):** há um Makefile para MinGW-w64 UCRT64 e
um guia de dependências e configuração do MariaDB/MySQL em
[`docs/windows-installation.md`](docs/windows-installation.md). A build nativa
ainda não tem um pacote de release validado; o caminho recomendado continua
sendo o WSL até que a compilação e o smoke test em Windows sejam executados.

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

Os bots magos também foram ajustados para usar `utamo vita` somente quando
estiverem com 20% de vida ou menos: a tentativa ocorre com chance de 1 em 3,
avaliada a cada cinco ciclos do bot. Isso reduz o uso contínuo de magic shield
e torna possível derrotá-los sem depender sempre de ajuda.

## Regras de guerra e bots

O servidor tem uma configuração de guerra voltada a personagens entre os
níveis **75 e 150**. Os limites estão em
`thaiswar_860_bots_working/data/lib/106-war.lua`; as vocações e magias ficam em
`data/XML/vocations.xml` e `data/spells/spells.xml`. A lógica de cura dos bots,
incluindo as quantidades de vida/mana restauradas e seus intervalos, fica em
`data/lib/105-bot_nowy.lua`.

Na guerra, o personagem é teleportado para um templo imediatamente ao morrer,
sem precisar sair e entrar de novo. O servidor registra frags, mortes e
assists e calcula experiência de acordo com dano, nível e histórico. Há
proteções contra farm: mortes entre personagens no mesmo IP não dão
experiência, e limites por IP/conta reduzem ou bloqueiam ganhos repetidos.
Personagens iniciantes ou com muitas mortes em relação aos frags também recebem
menos experiência.

Os bots são controlados por `data/globalevents/scripts/botmanager.lua`: 200
personagens são carregados na inicialização; o gerenciador mantém uma meta
variável de **20 a 100 jogadores no total** (jogadores humanos mais bots) e
altera até três bots por ciclo, executado a cada segundo. Bots desativados não
são desconectados: são movidos para uma posição reservada no mapa e deixam de
contar como online.

O comportamento dos bots inclui:

- cura e recuperação de mana simulando poções, sem consumir itens, com
  intervalos; ataques e curas variam conforme a vocação;
- seleção de alvos próximos, ignorando situações inválidas e verificando
  caminho ou linha de visão para atacar;
- patrulha por rotas e escadas configuradas para o mapa, cooperação para focar
  alvos e fuga com magia de velocidade e cura quando estão sob pressão;
- uso de `utamo vita` pelos magos somente em estado crítico, conforme a regra
  descrita acima.

**Limitações conhecidas:** os ataques são executados por scripts de combate;
os bots não consomem runas físicas do inventário. Não encontrei uma rotina
dedicada de anti-paralyze com atraso aleatório. As rotas e escadas usam
coordenadas do mapa atual e precisam ser revistas quando o mapa for trocado.
O projeto não mede nem garante um limite de bots ou consumo de CPU/RAM; faça
testes no seu ambiente antes de aumentar a população.

## Reposicionar todos os personagens no templo

Se trocar o mapa e quiser que todos os personagens existentes apareçam no
templo no próximo login, use `scripts/reset-player-positions.sql`. Isso altera
somente cidade e posição; níveis, itens e habilidades são preservados.

1. Pare o servidor com `Ctrl+C` no terminal em que ele está rodando.
2. Faça backup do banco:

   ```sh
   sudo mariadb-dump warots > "$HOME/warots-antes-de-mudar-posicoes.sql"
   ```

3. Abra `scripts/reset-player-positions.sql` e troque `town_id = 1` pelo ID de
   uma cidade existente no mapa novo.
4. Importe o arquivo pelo terminal do Ubuntu/WSL:

   ```sh
   sudo mariadb warots < scripts/reset-player-positions.sql
   ```

As coordenadas `0,0,0` fazem este servidor usar o templo da cidade selecionada
quando cada personagem entrar novamente. Se quiser definir coordenadas
específicas, edite `posx`, `posy` e `posz` no arquivo e use um ponto válido no
mapa. Faça isso com o servidor parado para evitar que ele salve as posições
antigas por cima da alteração. Para outro banco ou instalação Linux nativa,
ajuste o nome do banco no comando de importação.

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

Pull requests e atualizações em `main` compilam o servidor Linux, verificam PHP,
Lua e XML, rejeitam credenciais de banco inseguras e testam a importação do
schema MariaDB e o acesso PDO. Para publicar os pacotes Linux do servidor e do
site, envie uma tag no formato `v*` (por exemplo, `v0.1.0`); a Action cria o
release Linux continua seguindo esse fluxo. Em tags `v*`, uma Action separada
compila o servidor Windows x64, empacota suas DLLs e arquivos de dados e só
anexa o ZIP ao release depois de passar o smoke test nativo em runner Windows.
Até essa execução passar, não há pacote Windows validado publicado.
