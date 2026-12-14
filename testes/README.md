# Testes

Rodam o protótipo (`fonte/sindicancia-teste.html`) num Chromium sem interface, via Playwright.

## Preparar (uma vez)
```bash
pip3 install pytest playwright
playwright install chromium
```

## Rodar
```bash
python3 testes/rodar.py            # tudo: asserções + regressão (cerca de 5 minutos)
python3 testes/rodar.py --rapido   # só as asserções (cerca de 20 segundos)
python3 -m pytest testes/test_nucleo.py -k prorrogacao   # um teste só
```
Saída de capturas de tela: pasta temporária do sistema (ou a de `SAIDA_TESTES`).

## O que há
- `test_nucleo.py`: **asserções** das regras principais (ordem e numeração dos DIEx, DIEx da testemunha com data e anexos do sindicado, ofendido fora dos avulsos, texto da prorrogação, acentos do PDF, marca de minuta desligada por padrão, normas e temas semeados). Falham se a regra quebrar; qualquer erro de JavaScript na página também reprova o teste.
- `regressao/`: 34 scripts de **fumaça** (herdados do desenvolvimento): abrem uma tela ou fluxo e imprimem resultados. Passam se não houver exceção nem erro de JavaScript; **não** conferem o texto impresso (a maioria apenas mostra o que saiu, para um humano olhar). Nomes são históricos (`tcNN`), cada um exercita um assunto: `tc58` DIEx da testemunha e renumeração, `tc61` prorrogação, `tc59` acentos do PDF, `tc51` modelos de avulsos, `tc45`/`tc47` normas e clonagem de temas, `tc49` visualização de tema, `tc55` marca de minuta, entre outros.

## Limites
- Foram escritos e rodados num ambiente **sem internet**: Vue e Quill (CDN) não carregaram, então o editor rico (Quill) não foi exercitado. Na sua máquina, com internet, o editor roda de verdade; se algum teste de editor se comportar diferente, ajuste o teste.
- Nada aqui testa o **Laravel real** (rotas, banco, upload). Para isso use `tools/mock.php` como servidor de teste ou rode o sistema.
- Antes de acrescentar uma regra nova, escreva primeiro o teste dela em `test_nucleo.py`.
