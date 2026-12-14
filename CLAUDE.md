# Gestor Processual (Sindicância, IPM e PA)

Sistema de apoio a processos de sindicância do Exército, em protótipo de arquivo único (HTML + Vue/JS puro) servido por Laravel. Usuário: Leonardo Costa (desenvolvedor PHP/Laravel; Mac). **Responder sempre em português do Brasil.**

## Estrutura
- `fonte/sindicancia-teste.html`: protótipo original (ARQUIVO QUE SE EDITA). Todo o front vive aqui.
- `tools/transforma.py`: converte o protótipo para a versão Laravel (troca localStorage por gravação no servidor).
- `tools/sincronizar.sh`: roda a conversão e copia para `overlay/resources/app/prototipo.html` (e `fonte/prototipo.html`). **Rode após cada edição do protótipo.**
- `overlay/`: arquivos aplicados sobre o Laravel (rotas, controller, models, migration).
- `instalar.sh` / `iniciar.sh`: instalam o Laravel em `app-laravel/` e sobem o sistema. `tools/mock.php`: servidor PHP simulado das rotas para testes sem Laravel (`php -S 127.0.0.1:8765 tools/mock.php`).

## Leia antes de alterar
- `docs/ARQUITETURA.md`: como o código é organizado (peças, numeração, temas, exportação, Laravel).
- `docs/DECISOES.md`: regras e escolhas do usuário, que devem ser respeitadas.
- `docs/HISTORICO.md`: o que foi feito, em ordem, e as pendências conhecidas.

## Regras
- **Nunca usar dados reais** (nomes, saúde, PDFs de processos). Testes e exemplos só com dados fictícios (CICRANO DE SOUZA, TESTEMUNHA UM, FULANO DE TAL…).
- Nunca versionar `app-laravel/`, `*.sqlite`, `*.bak` (já no `.gitignore`).
- Alterações de interface não podem apagar dados já salvos; ao mudar estrutura, migrar no carregamento.
- Globais do protótipo: `db`, `atual`, `peca`, `PECAS` (`[id, fase, nome, pré-requisitos, campos, template, validação]`), `contexto`, `renumera`, `ordenaPecas`, `diex`, `montarDocx`, `baixarPdf`. Antes de criar helper novo, procurar se o nome já existe.
- Textos oficiais (DIEx, portarias, termos) seguem modelos do usuário; não reescrever sem pedido.

## Fluxo de trabalho
1. Editar `fonte/sindicancia-teste.html`.
2. `./tools/sincronizar.sh`
3. `python3 testes/rodar.py --rapido` (asserções) e, antes de commits grandes, `python3 testes/rodar.py` (tudo). Ver `testes/README.md`.
4. `./iniciar.sh` e recarregar com Cmd+Shift+R.
5. Commit e push.
