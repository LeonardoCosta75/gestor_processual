# Gestor processual (Sindicância, IPM e PA)

O **mesmo protótipo** validado no artefato (telas, fluxo, prazos, minutas, cadastros), rodando numa máquina local sobre Laravel:

- os dados (pessoas, OMs, processos e peças) ficam no **banco de dados** (SQLite);
- os **PDFs/imagens anexados** à portaria ficam em **disco** e aparecem, no processo, numa folha logo depois da folha de rosto do anexo.

A tela é idêntica ao protótipo porque o Laravel serve o próprio HTML dele (`overlay/resources/app/prototipo.html`), trocando só o armazenamento: em vez do navegador, o sistema grava no servidor.

> **Estado:** o front (carregar e gravar no servidor, enviar anexos, mostrar o documento) foi testado com um servidor PHP simulado das mesmas rotas. O lado Laravel (rotas, banco, upload) foi escrito sem poder rodar o framework no ambiente de desenvolvimento. Se algo falhar, envie a mensagem de erro.

## Instalação (Linux/macOS)

Precisa de **PHP 8.2+** (com `pdo_sqlite`, `mbstring`, `zip`) e **Composer**. Internet na instalação (baixa o Laravel) e também no uso (o protótipo carrega Vue, Quill e fontes de CDNs, como no artefato).

```bash
chmod +x instalar.sh iniciar.sh
./instalar.sh
./iniciar.sh
```

Windows: `instalar.bat` e `iniciar.bat`. Abra http://127.0.0.1:8000.

**macOS, atalho com duplo clique:** abra a pasta do projeto no Finder e dê dois cliques em **Gestor Processual** (o aplicativo com o ícone de documento). Ele instala (só na primeira vez), inicia o sistema e abre o navegador. Não mova o aplicativo para fora da pasta do projeto: para ter na Mesa ou no Dock, arraste-o com Cmd+Option para criar um atalho (alias). Para parar, feche a janela do Terminal ou use Ctrl+C. Se o macOS bloquear na primeira vez, clique com o botão direito, escolha Abrir e confirme. O arquivo `Iniciar Gestor Processual.command` é o que o aplicativo executa.

Atualizando de uma versão anterior: `git pull` e rode `./instalar.sh` de novo (ele troca os arquivos e ajusta o banco, sem baixar o Laravel outra vez).

## Onde ficam os dados

| O quê | Onde |
|---|---|
| Dados do sistema | `app-laravel/database/database.sqlite` (tabela `estado`) |
| Anexos (PDF/JPG/PNG) | `app-laravel/storage/app/private/anexos/` |

**Backup:** copie esses dois itens. **Não os envie ao Git** (`app-laravel/` está no `.gitignore`): contêm dados pessoais e de saúde. Use criptografia de disco.

Ao anexar na portaria, o arquivo é enviado na hora para o disco. Anexos removidos da portaria continuam no disco (nada é apagado automaticamente, por segurança).

## Como foi montado

- `fonte/prototipo.html`: o protótipo original, em um único arquivo.
- `tools/transforma.py`: gera `overlay/resources/app/prototipo.html` a partir do original. Para atualizar a tela depois de mudar o protótipo:
  `python3 tools/transforma.py fonte/prototipo.html overlay/resources/app/prototipo.html`
- `overlay/`: arquivos copiados por cima do Laravel novo (rotas, controlador, modelos, migração).

## Limites e próximos passos

- Hoje não há **login**: serve para uso local. Antes de colocar em rede, é preciso login, permissões e HTTPS.
- Os dados ficam num registro JSON (como no protótipo). Para multiusuário, o próximo passo é separar em tabelas (pessoas, OMs, processos, peças) e controlar quem edita o quê.
- A montagem do **PDF final dos autos** com os anexos juntados em ordem (no servidor) ainda não existe.
- Upload: o `iniciar.sh` sobe com `upload_max_filesize=512M`. Com Apache/Nginx, ajuste o `php.ini`.

## Indo para um servidor

No `.env`, troque `DB_CONNECTION` para `pgsql` e informe a conexão; rode `php artisan migrate`. Aponte o disco de anexos para um volume com backup. O código não muda.

## Desenvolvimento

O protótipo original está em `fonte/sindicancia-teste.html`. Após editá-lo, rode `./tools/sincronizar.sh` para gerar a versão do Laravel. Veja `CLAUDE.md` para as regras do projeto.
