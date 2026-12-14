import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':900})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(400)
    mk="getComputedStyle(document.querySelector('.folha-p'),'::after').content"
    print('padrão',pg.evaluate(mk), pg.evaluate("db.marcaMinuta"))
    pg.evaluate("tela='Opções';ver()"); pg.wait_for_timeout(200); pg.screenshot(path=SAIDA+'/o1.png')
    pg.click('input[type=checkbox]'); pg.wait_for_timeout(200); print(pg.evaluate("db.marcaMinuta"), pg.evaluate("document.body.classList.contains('marca')"))
    pg.evaluate("tela='Portarias';ver()"); pg.wait_for_timeout(300)
    print('ligada',pg.evaluate(mk))
