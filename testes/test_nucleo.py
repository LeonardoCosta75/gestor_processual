"""Testes com asserções das regras principais (pytest + Playwright).

Rodar:  python3 -m pytest testes/test_nucleo.py -q
Pré-requisito: pip install pytest playwright && playwright install chromium
O protótipo carrega Vue/Quill por CDN; os testes funcionam sem rede para o que
não depende do editor rico, mas o ideal é rodar com internet.
"""
import pytest
from playwright.sync_api import sync_playwright
from _comum import URL


@pytest.fixture(scope='module')
def navegador():
    with sync_playwright() as p:
        b = p.chromium.launch()
        yield b
        b.close()


@pytest.fixture()
def pg(navegador):
    page = navegador.new_page(viewport={'width': 1400, 'height': 1100})
    erros = []
    page.on('pageerror', lambda e: erros.append(str(e)))
    page.goto(URL)
    page.wait_for_timeout(500)
    page.erros = erros
    yield page
    assert erros == [], f'erros de JavaScript: {erros}'
    page.close()


def exemplo(pg):
    pg.evaluate('exemplo()')
    pg.wait_for_timeout(400)


def test_marca_de_minuta_desligada_por_padrao(pg):
    assert not pg.evaluate('db.marcaMinuta')


def test_normas_e_temas_semeados(pg):
    assert pg.evaluate('db.normas.length') == 13
    temas = pg.evaluate("db.temas.map(t=>[t.nome,t.grupo,t.sub])")
    assert ['Acidente em serviço (genérico)', 'Acidente em serviço', 'Genérico'] in temas
    assert ['Acidente em serviço (TAF)', 'Acidente em serviço', 'TAF'] in temas


def test_ofendido_nao_e_documento_avulso(pg):
    assert 'not_ofendido' not in pg.evaluate('AVULSAS')


def test_testemunha_logo_apos_sindicado_na_ordem_do_fluxo(pg):
    ids = pg.evaluate('PECAS.map(p=>p[0])')
    assert ids.index('not_testemunha') == ids.index('not_sindicado') + 1
    assert pg.evaluate('NUM_GRUPOS.diex.slice(0,3)') == ['not_sindicado', 'not_testemunha', 'com_cmt']


def test_motivo_da_prorrogacao(pg):
    padrao = 'a necessidade de documentos complementares comprobatórios junto aos autos'
    assert pg.evaluate("motProrr('')") == padrao
    assert pg.evaluate("motProrr('<p>Necessidade de oitiva de <b>testemunha</b>.</p>')") == 'necessidade de oitiva de testemunha'


def test_texto_do_diex_de_prorrogacao(pg):
    exemplo(pg)
    pg.evaluate("abrirModalPeca('diex_prorrog')")
    pg.wait_for_timeout(300)
    pg.fill('[name=data]', '2026-10-06')
    pg.click('[data-ok]')
    pg.wait_for_timeout(400)
    texto = pg.evaluate("(()=>{const q=atual.pecas.filter(x=>x.id=='diex_prorrog').pop();peca=q;ver();return document.querySelector('#folha').innerText})()")
    texto = ' '.join(texto.split())  # a folha quebra o texto em várias linhas
    assert 'Solicito a V Sa a prorrogação do prazo inicial da sindicância' in texto
    assert 'em que figura como sindicado' in texto
    assert 'tendo em vista a necessidade de documentos complementares' in texto


def test_acentos_no_pdf_com_nome_em_nfd(pg):
    assert pg.evaluate("win('Prontuário'.normalize('NFD'))") == 'Prontuário'


def test_numeracao_dos_diex_cronologica_e_so_diex_imprime_numero(pg):
    exemplo(pg)
    nums = pg.evaluate("atual.pecas.filter(x=>NUM_GRUPOS.diex.includes(x.id)).map(x=>x.num)")
    assert nums == sorted(nums) and nums[0] == '001'
    assert len(set(nums)) == len(nums)
    despacho = pg.evaluate("atual.pecas.find(x=>x.id=='despacho')")
    assert despacho['num'] == ''


def test_diex_da_testemunha_herda_data_e_anexos_do_sindicado(pg):
    exemplo(pg)
    pg.evaluate("atual.pecas.find(x=>x.id=='not_sindicado').v.anexos=[{orig:'Parte.pdf',nome:'Parte do fato',arq:'a1',tipo:'application/pdf'}];atual.pecas=atual.pecas.filter(x=>x.id!='not_testemunha');renumera(atual);ver()")
    pg.wait_for_timeout(300)
    assert not pg.evaluate("oculta(atual,'not_testemunha')")
    pg.evaluate("abrirPeca('not_testemunha')")
    pg.wait_for_timeout(300)
    data_sdo = pg.evaluate("atual.pecas.find(x=>x.id=='not_sindicado').data")
    assert pg.evaluate("document.querySelector('[name=data]').value") == data_sdo
    pg.click('[data-ok]')
    pg.wait_for_timeout(400)
    ordem = pg.evaluate("atual.pecas.filter(x=>NUM_GRUPOS.diex.includes(x.id)).map(x=>x.id)")
    assert ordem[:3] == ['not_sindicado', 'not_testemunha', 'com_cmt']
    sdo = pg.evaluate("atual.pecas.find(x=>x.id=='not_sindicado').v.anexos.map(a=>a.nome)")
    tst = pg.evaluate("atual.pecas.find(x=>x.id=='not_testemunha').v.anexos.map(a=>a.nome)")
    assert sdo == ['Parte do fato'] and tst == sdo


def test_peca_do_testemunha_some_sem_testemunha_vinculada(pg):
    exemplo(pg)
    pg.evaluate("atual.tst=[];ver()")
    assert pg.evaluate("oculta(atual,'not_testemunha')")


def test_marca_de_minuta_so_aparece_quando_ligada(pg):
    exemplo(pg)
    pg.evaluate("db.marcaMinuta=false;ver()")
    assert not pg.evaluate("document.body.classList.contains('marca')")
    pg.evaluate("db.marcaMinuta=true;ver()")
    assert pg.evaluate("document.body.classList.contains('marca')")


def test_todas_as_pecas_do_processo_geram_sem_erro(pg):
    exemplo(pg)
    ids = pg.evaluate("atual.pecas.map(x=>x.id)")
    for i in ids:
        pg.evaluate(f"(()=>{{peca=atual.pecas.find(x=>x.id=='{i}');ver()}})()")
    # o fixture falha o teste se houve qualquer erro de JavaScript
