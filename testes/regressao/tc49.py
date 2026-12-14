import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':900})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("tela='Temas';ver()"); pg.wait_for_timeout(200)
    pg.click('button[aria-label="Visualizar tema"] >> nth=1'); pg.wait_for_timeout(300)
    pg.click('.aba >> nth=1'); pg.wait_for_timeout(150)
    print(pg.evaluate("document.querySelectorAll('.tm-ver li').length"))
    pg.screenshot(path=SAIDA+'/v1.png')
    pg.click('text=Editar'); pg.wait_for_timeout(200); print(pg.evaluate("document.querySelector('[name=nome]').value"))
