# Decisões do projeto

Regras e escolhas definidas pelo usuário (Leonardo Costa) durante o desenvolvimento. **Respeitar ao alterar o sistema.** Se uma decisão mudar, atualize este arquivo.

## Regras gerais
- Responder e escrever textos em **português do Brasil**.
- **Dados fictícios apenas.** Nunca copiar dados reais de PDFs de processos ou imagens de modelo (há dados pessoais e de saúde). Nomes de teste: CICRANO DE SOUZA, BELTRANO DA SILVA, FULANO DE TAL, TESTEMUNHA UM/DOIS.
- Nada de dados do usuário no Git: `app-laravel/`, `*.sqlite`, `*.bak` ficam no `.gitignore`.
- Mudanças de interface não podem apagar dados já salvos; ao mudar a estrutura, migrar no carregamento.
- Sem login: uso local, por uma pessoa por máquina.
- Modelos de texto oficiais (DIEx, termos, certidões) vêm do usuário. Não reescrever por conta própria.

## Fluxo e peças
- **DIEx da testemunha** (`not_testemunha`): vem logo depois do DIEx de notificação do sindicado. Só aparece se houver testemunha cadastrada e vinculada à portaria. Nasce com a mesma data do DIEx do sindicado, a data/hora da audiência calculada a partir do sindicado (`thora` + índice × `tinter`) e **os mesmos anexos do sindicado**.
- **DIEx do ofendido/denunciante** (`not_ofendido`): **não é documento avulso**. Fica no fluxo (fase 2, depois do DIEx da testemunha) e só aparece se houver ofendido/denunciante vinculado ainda não notificado.
- Peças do sindicado só aparecem quando há sindicado.
- DIEx do comandante/chefe: um por sindicado, com o sindicado e as testemunhas do mesmo chefe.
- Inquirições: ordem sindicado, testemunha, ofendido/denunciante; ocultas sem vínculo. O sistema valida choque de horário no mesmo dia (não a ordem).
- Numeração cronológica por tipo. **Só DIEx e ofício imprimem número** (001, 002…). Ao mudar a ordem, `renumera` refaz tudo; processos antigos são renumerados ao carregar.
- Anexo repetido só aparece na primeira vez; o DIEx de remessa informa o total de folhas.
- **DIEx de prorrogação de prazo** segue o modelo do usuário: "Solicito a V Sa a prorrogação do prazo inicial da sindicância, instaurada por intermédio da {portaria}, em que figura como sindicado {o/a} {nome}, integrante {unidade}, tendo em vista {motivo}." O motivo é uma linha de texto (padrão: "a necessidade de documentos complementares comprobatórios junto aos autos"). O número de dias existe só para o prazo e não é impresso. "Portaria nº" fica como o sistema escreve.
- Relatório gerado automaticamente com fatos apurados a partir das inquirições; folhas citadas acompanham a posição atual das peças.

## Documentos avulsos
- Todos têm máscara (modelo) escolhida num seletor, carregada no editor com a formatação do tipo. Há 10 modelos de DIEx/ofício, 9 de certidão e 6 de juntada. Se o editor já tem texto, pede confirmação antes de substituir.
- O DIEx do ofendido **não** está entre os avulsos (ver acima).

## Administração
- **Temas** organizados em categoria > subtema, com expandir/recolher. Podem ser clonados e editados; há visualização somente leitura. O tema genérico se chama "Acidente em serviço (genérico)"; o subtema TAF cita a Diretriz EB20-D-03.053 e a Port 324-DGP. **Conferir os itens da diretriz no documento oficial** (foram lidos por extração automática).
- **Normas**: menu próprio com links. Só entram links verificados. Os do sgex.eb.mil.br não puderam ser abertos pelo ambiente de desenvolvimento e foram mantidos por constarem em buscas; **confirmar no navegador**. Manual TFM EB20-MC-10.350 ficou de fora (sem link direto).
- **Opções**: a marca "MINUTA DE TESTE - sem valor oficial" fica **desligada por padrão**; quando ligada, aparece na tela, no PDF e no docx.

## Exportação
- Nomes de anexos com acento devem sair corretos no PDF (a conversão usa NFC).
- Título das peças sublinhado e colado na linha do NUP; assinatura do sindicante e nome da ciência não ficam sozinhos no topo da página.

## Distribuição (em estudo, não implementado)
- O usuário quer um instalável para os **três sistemas que possui (Mac, Windows, Linux)**, só para uso próprio. Caminho cogitado: NativePHP (um build em cada sistema; sem assinatura paga; dados não sincronizam entre máquinas, então prever exportar/importar backup). Não testado com a versão do Laravel do projeto.
- Hoje: Mac com `Gestor Processual.app` (abre o Terminal e roda `iniciar.sh`; PHP e Composer instalados); ícone em `tools/` (`gerar-icone.sh` como plano B).

## Fora do Git
- "Autos em Trilha" e "Mesa de autos" são artefatos alternativos do ambiente Claude, independentes deste repositório; decidido deixar como estão.
