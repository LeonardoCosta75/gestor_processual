import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    pg.evaluate("abrirModalPeca('diex_prorrog')"); pg.wait_for_timeout(300)
    print(pg.evaluate("document.querySelector('[name=motivo]').value"))
    pg.fill('[name=data]','2026-10-06'); pg.click('[data-ok]'); pg.wait_for_timeout(400)
    print(pg.evaluate("(document.querySelector('#modal-peca .erro')||{}).innerText||''"))
    t=pg.evaluate("(()=>{const q=atual.pecas.filter(x=>x.id=='diex_prorrog').pop();peca=q;ver();return document.querySelector('#folha').innerText})()")
    i=t.find('Solicito'); print(t[i:i+520])
    # peça antiga com motivo em HTML
    print(pg.evaluate("motProrr('<p>Necessidade de oitiva de <b>testemunha</b>.</p>')"))
