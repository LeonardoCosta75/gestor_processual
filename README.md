# Gestor processual (Sindicância, IPM e PA) — fase 1

Versão em Laravel do protótipo de sindicância, para rodar **numa máquina local**, com banco de dados e PDFs guardados em disco. Foi escrito para depois ir para um servidor sem mudar o código (só a configuração).

> **Estado:** os serviços de datas, textos e peças têm testes e passam (`php testes/servicos.php`). O restante (rotas, telas, upload) foi escrito sem poder rodar o Laravel no ambiente de desenvolvimento, que não tinha acesso ao Packagist. **Ainda não foi executado de ponta a ponta.** Rode `./instalar.sh`, teste o fluxo abaixo e me passe qualquer erro que aparecer.

## O que a fase 1 faz

- Cadastro de **OMs** e de **Partes no processo** (posto, nome, nome de guerra, cargo, seção, OM e "Designado como" autoridade instauradora e/ou sindicante).
- **Nova portaria** (Sind, IPM ou PA) com autoridade, sindicante, sindicados, testemunhas e ofendidos.
- **Texto da portaria e objeto gerados automaticamente** a partir dos dados cadastrados, e atualizados enquanto você não editar à mão.
- **Autos** gerados ao salvar a portaria (sem pedir data).
- **Termo de abertura** (informa só o recebimento; data = 1º dia útil seguinte) e **Juntada** gerada junto, com a mesma data. Prazo de 30 dias corridos com feriados em `config/sindicancia.php`.
- **Anexos da portaria**: upload de PDF/JPG/PNG, **gravados em disco**, na ordem de inserção, com nome editável, reordenação e remoção. Na visualização do processo, cada anexo mostra o PDF **real** no seu lugar (visualizador do navegador).

Ficam para as próximas fases: despacho, notificações (DIEx), inquirições, defesa, alegações finais, relatório e solução; montagem do PDF final dos autos com os anexos juntados; PA com funções definitivas; login e permissões.

## Instalação (Linux/macOS)

Precisa de **PHP 8.2+** (com `pdo_sqlite`, `mbstring`, `zip`) e **Composer**, e de internet só nesta etapa.

```bash
./instalar.sh
./iniciar.sh
```

Windows: `instalar.bat` e `iniciar.bat`. Depois abra http://127.0.0.1:8000.

O `instalar.sh` baixa o Laravel em `app-laravel/`, copia por cima os arquivos da pasta `overlay/`, cria o banco SQLite, as tabelas e três pessoas e uma OM **fictícias** para você experimentar.

## Roteiro de teste

1. **OMs**: confira a OM de exemplo (ou cadastre a sua, com o cabeçalho).
2. **Partes no processo**: cadastre quem for autoridade (precisa de cargo) e sindicante; marque "Designado como".
3. **Processos → Nova portaria**: preencha, escolha sindicado(s) e veja o teor e o objeto se montarem sozinhos. Anexe 2 ou 3 PDFs e salve.
4. Na tela do processo: **Autos** já existe; a **Portaria** lista os anexos; cada **anexo** abre o PDF no lugar dele. Informe o recebimento em **Termo de abertura** e confira a **Juntada**.
5. Feche e reabra o navegador (ou reinicie o servidor): os dados e PDFs continuam lá.

## Onde ficam os dados

| O quê | Onde |
|---|---|
| Banco de dados | `app-laravel/database/database.sqlite` |
| PDFs anexados | `app-laravel/storage/app/private/anexos/<id do processo>/` |

**Backup:** copie esses dois itens. **Não os envie ao Git** (o `.gitignore` já bloqueia `app-laravel/`): contêm dados pessoais e de saúde. Use criptografia de disco na máquina.

## Limite de upload

O `iniciar.sh` sobe o servidor com `upload_max_filesize=512M` e `post_max_size=520M`. Se usar Apache/Nginx, ajuste o `php.ini` com valores equivalentes.

## Testes

```bash
php testes/servicos.php
```

Cobre dias úteis e corridos, datas por extenso, nome de guerra em negrito, texto da portaria, objeto (extraído da portaria ou montado pelos dados) e as peças.

## Indo para um servidor depois

1. Instale em servidor com PHP, Nginx/Apache e PostgreSQL.
2. No `.env`: `DB_CONNECTION=pgsql` e os dados de conexão; rode `php artisan migrate`.
3. Aponte o disco de anexos para um volume com backup (`FILESYSTEM_DISK`/`config/filesystems.php`) — o código usa o disco `local` e não muda.
4. Antes de abrir para a rede: **login e permissões** (hoje não há, é de uso local), HTTPS e registro de quem acessou cada processo.

## Estrutura

```
overlay/            arquivos copiados por cima do Laravel novo
  app/Support/      Datas, Textos e Pecas (sem dependência do framework)
  app/Models/       Om, Pessoa, Sindicancia, Anexo
  app/Http/Controllers/
  database/         migração e seeder
  resources/views/
  routes/web.php
  config/sindicancia.php   feriados, tipos de processo, limites de anexos
testes/servicos.php
instalar.sh|bat, iniciar.sh|bat
```
