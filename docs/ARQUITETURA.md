# Arquitetura do protótipo

Referência de como o código está organizado. Os nomes abaixo existem em `fonte/sindicancia-teste.html` (procure pelo nome; números de linha mudam).

## Visão geral
- **Um arquivo só** (HTML + CSS + JS, Vue 3 por CDN, Quill por CDN, pdf.js por CDN). Não há build.
- **Estado único** `db`: `om` (organizações), `pes` (pessoas), `sind` (sindicâncias), `feriados`, `temas`, `normas`, `temasFechados`, e as marcas de semeadura `normasSemeado`, `temaTafSemeado`, além de `marcaMinuta`.
- `gravar()` persiste `db`. No protótipo solto grava no `localStorage`; na versão Laravel o `tools/transforma.py` troca isso por `PUT /api/estado` (SQLite, tabela `estado`).
- Tela redesenhada por `ver()` (re-render completo, sem Vue reativo por componente). Cada tela é uma função: `telaOpcoes`, `telaTemas`, `telaNormas`, painel, processo…
- Dados de exemplo são **fictícios** (FULANO DE TAL, BELTRANO DA SILVA, CICRANO DE SOUZA).

## Peças do processo (`PECAS`)
Cada item: `[id, fase, nome, pré-requisitos, campos, template(c,v), validação(c,v)]`.
- Campos: `[chave, rótulo, tipo, padrão, opcional(1), opções]`. Tipos: `text date time number area rich sel pessoa anexos tsel ssel tipoinq temasel perg modelo`.
- `template(c,v)` devolve o HTML da peça a partir do contexto `c` (`contexto(s,p)`) e dos valores `v` digitados.
- Fluxo em 8 fases: 1 Abertura (capa, termo de abertura, juntada, portaria, anexo da portaria), 2 Despacho e notificações, 3 Inquirições, 4 Defesa prévia e instrução, 5 Alegações finais, 6 Relatório e remessa, 7 Autoridade instauradora, 8 Documentos avulsos.
- `oculta(s,id)` decide se a peça aparece no fluxo (ex.: peças do sindicado só com sindicado; testemunha só com testemunha vinculada; ofendido só com ofendido/denunciante vinculado e ainda não notificado).
- `proxPeca` = próxima peça a gerar; `cumpre`/`faltam` verificam pré-requisitos.
- `criar`, `atualizar`, `gerar` criam/alteram peças no processo.

## Ordenação e numeração
- `ordenaPecas(s)`: ordena as peças do processo pela ordem de `PECAS`; avulsas (`AVULSAS`) entram por data. É chamada também ao carregar, para todos os processos.
- `renumera(s)`: numera por grupo (`NUM_GRUPOS`: diex, oficio, despacho, juntada, certidao), por data e depois pela posição. **Só DIEx e ofício imprimem o número** (`NUM_IMPRESSO`, formato 001); os demais usam só ordem interna (`seq`).
- Ordem dos DIEx: sindicado, testemunha, comandante, alegações, ofendido, prorrogação, remessa, avulso.

## Texto e formatação
- `diex(c,para,assunto,corpo,artigo,anexos)`: monta o cabeçalho padrão do DIEx.
- `numeraItens`: numera só parágrafos `<p style="text-indent:50px">`. Alíneas são parágrafos `<p class="pc-n">a) …</p>` (não usar `<ol>`: duplica a numeração).
- Helpers de texto: `nomeH` (nome com negrito do nome de guerra), `srH`, `artP`, `unidDe` (devolve "do/da X"), `portariaRef`, `anexosLst`, `motProrr`.
- Editor rico: classe `.ed-t`, `edSync`, Quill (`cQ`, `paraQuill`), `limpaHtml` preserva `pc-i`/`pc-n`, recuos e entrelinhas.
- Folhas: `folha` e `pintaFolhas` marcam as folhas A4 na visualização; `.folha-p` é a página.

## Modelos para documentos avulsos
- Campo `modelo` em `entrada()`; `aplicaModelo(id,sel)` carrega o texto no editor via `edPoe(k,h)`.
- `MODELOS_AV = {diex_avulso, oficio_avulso → MOD_COM; certidao → MOD_CERT; juntada_extra → MOD_JUNT}`.
- Variáveis `{portaria,nup,sdo,om,aut,fato}` resolvidas por `modTok`/`modSub`. Se já há texto, `confirmaDlg` pergunta antes de substituir.

## Temas e normas (Administração)
- Tema = conjunto de perguntas por tipo de inquirido, documentos, diligências, quesitos e base legal. Campos `grupo`/`sub` formam a árvore (categoria > subtema); `temaCat`, `temaOpts` (optgroups), `linhasTemas` (lista em árvore, expandir/recolher guardado em `db.temasFechados`).
- Temas de sistema: `TEMA_ACID` (acidente em serviço, genérico) e `TEMA_TAF` (subtema TAF, montado a partir do primeiro com `maisPerg`). Semeados uma vez (`db.temaTafSemeado`).
- `verTema` (visualização somente leitura), `clonarTema` (cópia "X (cópia)" sem a marca `sistema`).
- Normas: `NORMAS_PAD` (13 itens semeados uma vez via `db.normasSemeado`), `telaNormas`.

## Prazos
- Prazo inicial: 30 dias corridos a partir de `s.receb` (`corridos`, `situacao`). Cada DIEx de prorrogação soma dias (`diasPror`, `prazoFinal`). O campo `dias` do DIEx **não é impresso** no texto, só alimenta o prazo.
- Inquirições: o sistema valida choque de horário no mesmo dia e sugere data/horário livres.

## Exportação
- PDF: `baixarPdf` monta o PDF à mão; `win()` converte texto para WinAnsi **com `normalize('NFC')`** (nomes de arquivo no Mac vêm em NFD e perdiam os acentos).
- Word: `montarDocx(html,rodape)`.
- Marca "MINUTA DE TESTE - sem valor oficial": só aparece se `db.marcaMinuta` (Administração > Opções, desligada por padrão): na tela (`body.marca .folha-p::after`), no rodapé do PDF e do docx.

## Versão Laravel
- `tools/transforma.py` aplica ~11 substituições exatas (`rep(a,b)` falha se o trecho não existir uma vez só): CSRF e estado vindo do servidor, gravação em fila, upload de anexos, exibição do anexo página a página (pdf.js).
- Rotas: `GET /`, `PUT /api/estado`, `POST /api/anexos`, `GET /api/anexos/{arquivo}`. Sem login (uso local).
- Dados: `app-laravel/database/database.sqlite` e `app-laravel/storage/app/private/anexos/` (nunca no Git).
- `iniciar.sh` copia `overlay/` para `app-laravel/` a cada início (por isso `git pull` já vale).
