# Histórico do desenvolvimento

Como o sistema foi construído, em ordem, com o que foi feito e como foi implementado. Os hashes são commits deste repositório (`git show <hash>`). O trabalho começou como protótipo de arquivo único num artefato do Claude e depois ganhou a versão Laravel; o repositório começou em 12/12/2026.

## 1. Protótipo (antes do Git)
Protótipo de teste para montar processos de sindicância: painel com prazos e situação, cadastros (OMs, pessoas), geração das peças em ordem (`PECAS`), pré-visualização em folhas A4, exportação em PDF e Word. Dados só no `localStorage`. Detalhes de código em `ARQUITETURA.md`.

## 2. Versão Laravel (12 e 13/12)
- `2386dec` Fase 1: Laravel com anexos em disco. `645ddc0` o Laravel passa a servir **o mesmo HTML do protótipo**, com dados no banco e anexos no disco. Implementação: `tools/transforma.py` reescreve o protótipo (CSRF, estado vindo do servidor, gravação em fila, upload). Rotas e controller em `overlay/`.
- `bfa276c` o roteador embutido do PHP precisa rodar de dentro de `public`. `e9a061b` o `iniciar` copia `overlay/` a cada início, para o `git pull` valer.
- `a91fce6` anexos: páginas A4 na rolagem via pdf.js, sem folha de rosto gerada nem visualizador embutido.
- Atalho no Mac: `e0cfde2`, `3528c7d` (app "Gestor Processual"), ícone da balança (`9f0168e`, `eff3ebe`, `836e031` com `tools/gerar-icone.sh`; o `.icns` só com blocos PNG padrão depois de uma versão corrompida).

## 3. Editor e formatação (13/12)
- `0e170a8`, `bac8bc2`, `c4b4732`, `330b3b6`: editor preserva recuos, entrelinhas e quebras de linha suaves (Shift+Enter); abre fiel ao texto gerado e só grava se houver alteração; ícones da barra padronizados.
- `7b7790c` título sublinhado colado ao NUP; `2f0664e`, `e9b38a2` espaçamentos da portaria e anexos após o Assunto.
- `f36131f`, `1b4d425` assinatura e nome da ciência não ficam isolados no topo da página.

## 4. Fluxo de notificações (13/12)
- `355cc7f` despacho gerado a partir dos sindicados e testemunhas.
- `6a0d81c` DIEx do sindicado no novo modelo (testemunhas, anexos, ciência).
- `9c79a7d` DIEx do comandante/chefe, um por sindicado. `fd40cb0` DIEx da testemunha só quando não coberta pelo do chefe (regra revista em 14/12, ver adiante); DIEx do ofendido sai do fluxo.
- `76dc35e` **numeração cronológica por tipo** (`NUM_GRUPOS`, `renumera`); só DIEx e ofício imprimem o número.

## 5. Inquirições e temas (13/12)
- `4d48037`, `f982997` selects de tema e tipo de inquirido, perguntas ordenáveis, denunciante, qualificação estruturada; **Temas** em Administração com o tema Acidente em serviço; termo de inquirição gerado automaticamente.
- `cdd5bdf`, `8c2024e` ordem e visibilidade das inquirições; **validação de choque de horário** e sugestão de data/hora livres. `0c89d6b` mais espaço para assinatura Gov.br. `54918b2` testemunha de inquirição citada no encerramento do termo.
- `f125617` correção das folhas: anexos da portaria e paginação multi-folha dos termos.

## 6. Defesa, alegações, relatório, remessa (13/12)
- `7f8bc16` certidão de defesa prévia e termo de encerramento da instrução; `46f2d37`, `7feb39f`, `7203417` despacho, DIEx e certidão de alegações finais; `e4d729e`, `f397649` DIEx de prorrogação de prazo.
- Relatório (`4ff5f3e`, `4780348`, `3e05a51`, `6bee38f`, `8ed65e6`, `32088c9`, `0635b29`): gerado com numeração de folhas, fatos apurados narrados a partir das inquirições, fundamento/origem/indícios em editor, opções de indícios com NÃO em negrito, parágrafo final do acidente.
- `702ad48`, `fe2a550` termo de encerramento dos trabalhos com autoridade instauradora; `164e4fc` folhas citadas acompanham a posição atual; contagem de páginas dos anexos PDF; `d3d7fd2` anexo repetido só na primeira vez e remessa informa total de folhas; `1263da7` negrito do nome de guerra mais robusto e cabeçalho dos autos acompanha a OM.

## 7. Administração: normas, temas e modelos (13/12)
- `9566c9c` menu **Normas** (13 normas, links verificados quando possível) e clonagem de temas.
- `9757011` temas por categoria e subtema, árvore com expandir/recolher; subtema **TAF** com perguntas e base legal próprias. `e05f380` visualização de tema (ícone de olho); `c682eab` cabeçalho "Em uso" sem quebra.
- `15ab88b` **modelos (máscaras) para os documentos avulsos** (DIEx/ofício, certidão, juntada), carregados no editor com formatação adequada.
- `70bfa24` notificação do ofendido sai dos avulsos e fica no fluxo.

## 8. Ajustes de 14/12
- `fd351c9` opção em Administração para ligar a marca de minuta de teste (desligada por padrão).
- `aab552c` **DIEx da testemunha no fluxo logo após o do sindicado**: só com testemunha vinculada, mesma data, mesmos anexos; renumeração dos DIEx existentes; **acentos dos nomes de anexos no PDF** corrigidos (NFC). Também foi corrigido um erro antigo ao marcar folhas quando um anexo duplicado fica oculto.
- `ab950d0` novo modelo do DIEx de prorrogação de prazo (motivo em texto simples, dias não impressos).
- `53dc181` fonte do protótipo, `tools/sincronizar.sh`, mock e `CLAUDE.md` no repositório, para continuar no VS Code.

## Como foi testado
Durante o desenvolvimento, scripts em Python com Playwright rodavam a cada mudança (fluxo de peças, numeração, anexos, temas, normas, modelos, marca de minuta, PDF/docx, testemunha, prorrogação). Em 14/12 eles foram trazidos para o repositório em `testes/` (34 scripts de fumaça em `testes/regressao/` e 12 testes com asserções em `testes/test_nucleo.py`), com executor `testes/rodar.py`. Ver `testes/README.md` para o que cobrem e o que não cobrem. O servidor simulado `tools/mock.php` reproduz as rotas do Laravel para testar sem o framework.

## Pendências e riscos conhecidos
- O **Laravel real nunca rodou de ponta a ponta** no ambiente de desenvolvimento (sem instalação de pacotes). Foi escrito e testado contra o mock. Se `./iniciar.sh` falhar, a mensagem de erro dirá onde.
- Contagem de páginas de PDF para as folhas (`setPags`, definido pelo `transforma.py` na versão Laravel) só se confirma com arquivos reais carregados.
- Anexos reais não são mesclados no PDF final do processo no servidor (hoje a mesclagem é só visual).
- Links de normas do sgex.eb.mil.br e itens da Diretriz do TAF precisam de conferência manual.
- Não confirmado se o ícone do app aparece correto no Finder (plano B: `./tools/gerar-icone.sh`).
- Pendente de resposta: a observação de que a testemunha de inquirição não sai impressa no termo do sindicado (aguardava captura de tela).
- Ideias não feitas: mais subtemas (acidente de trânsito em viatura, pista de pentatlo, TFM); imprimir os dias de prorrogação no texto do DIEx; empacotamento com NativePHP.
