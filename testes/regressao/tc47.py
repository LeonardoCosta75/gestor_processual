import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':900})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("tela='Temas';ver()"); pg.wait_for_timeout(200)
    print(pg.evaluate("document.querySelectorAll('main tbody tr').length"))
    pg.screenshot(path=SAIDA+'/t1.png')
    pg.click('.tm-tg'); pg.wait_for_timeout(150); print(pg.evaluate("document.querySelectorAll('main tbody tr').length"))
    pg.click('.tm-tg'); pg.wait_for_timeout(150)
    pg.click('button[aria-label="Clonar tema"] >> nth=1'); pg.wait_for_timeout(300)
    print(pg.evaluate("[document.querySelector('[name=nome]').value,document.querySelector('[name=grupo]').value,document.querySelector('[name=sub]').value]"))
    pg.fill('[name=sub]','TAF corrida'); pg.click('[data-ok]'); pg.wait_for_timeout(200)
    print(pg.evaluate("db.temas.map(t=>t.nome+'/'+t.grupo+'/'+t.sub).join(' | ')"))
    pg.screenshot(path=SAIDA+'/t2.png')
    pg.evaluate("tela='Sindicâncias';ver()") 
    pg.evaluate("exemplo()"); pg.wait_for_timeout(300)
    print(pg.evaluate("typeof temaOpts(null,'')"), pg.evaluate("temaOpts(1,'').includes('optgroup')"))
