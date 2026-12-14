import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1000})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.on('console',lambda m:print('CE',m.text) if m.type=='error' else None)
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("irTela('Normas')") if pg.evaluate("typeof irTela")=='function' else None
    pg.evaluate("tela='Normas';ver()"); pg.wait_for_timeout(300)
    print(pg.evaluate("document.querySelectorAll('main tbody tr').length"), pg.evaluate("[...document.querySelectorAll('.abas .aba')].map(b=>b.textContent).join('|')"))
    print(pg.evaluate("[...document.querySelectorAll('nav *')].some(e=>e.textContent.trim()=='Normas')"))
    pg.screenshot(path=SAIDA+'/n1.png')
    pg.click('.abas .aba:nth-child(2)'); pg.wait_for_timeout(200); print(pg.evaluate("document.querySelectorAll('main tbody tr').length"))
    pg.click('button.arq'); pg.wait_for_timeout(200)
    pg.fill('[name=titulo]','Norma teste'); pg.fill('[name=ref]','Portaria X'); pg.fill('[name=url]','xx')
    pg.click('[data-ok]'); print(pg.inner_text('.erro'))
    pg.fill('[name=url]','https://exemplo.gov.br/a'); pg.screenshot(path=SAIDA+'/n2.png'); pg.click('[data-ok]'); pg.wait_for_timeout(200)
    print(pg.evaluate("document.querySelectorAll('main tbody tr').length"))
    # temas clone
    pg.evaluate("tela='Temas';ver()"); pg.wait_for_timeout(200)
    pg.click('button[aria-label="Clonar tema"]'); pg.wait_for_timeout(300)
    print(pg.evaluate("document.querySelector('[name=nome]').value"), pg.evaluate("db.temas.length"))
    pg.fill('[name=nome]','Meu tema clonado'); pg.click('[data-ok]'); pg.wait_for_timeout(200)
    print(pg.evaluate("db.temas.map(t=>t.nome+':'+!!t.sistema).join(' | ')"))
    pg.screenshot(path=SAIDA+'/n3.png')
