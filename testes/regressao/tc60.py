import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page()
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    pg.evaluate("atual.pecas.find(x=>x.id=='not_sindicado').v.anexos=[{orig:'Parte.pdf',nome:'Parte do fato',arq:'a1',tipo:'application/pdf'}];atual.pecas=atual.pecas.filter(x=>x.id!='not_testemunha');renumera(atual);ver()"); pg.wait_for_timeout(300)
    pg.evaluate("abrirPeca('not_testemunha')"); pg.wait_for_timeout(300)
    print(pg.evaluate("pAnx.map(a=>a.nome)"), pg.evaluate("document.getElementById('pa_l').innerText"))
    pg.click('[data-ok]'); pg.wait_for_timeout(300)
    print(pg.evaluate("atual.pecas.find(x=>x.id=='not_testemunha').v.anexos.map(a=>a.nome)"))
