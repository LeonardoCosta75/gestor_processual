import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); g=b.new_page(viewport={'width':1280,'height':860}); errs=[]; g.on('pageerror',lambda e:errs.append(str(e)))
    g.goto(URL); g.evaluate('exemplo()')
    g.locator('[aria-label="Expandir informações"]').click() if g.locator('[aria-label="Expandir informações"]').count() else None; g.click('.rg-pino >> nth=0'); g.screenshot(path='s1.png')
    g.click('nav >> text="Painel"'); g.screenshot(path='s2.png')
    g.click('nav >> text="OM"'); g.click('.tema >> nth=1'); g.screenshot(path='s3.png')
    g.click('nav >> text="Calculadora de Prazos"'); g.fill('[name=base]','2026-12-18'); g.screenshot(path='s4.png')
    g.set_viewport_size({'width':390,'height':800}); g.click('#hamb'); g.click('nav >> text="Partes no Processo"'); print('overflow',g.evaluate('document.body.scrollWidth')); print(errs); b.close()
