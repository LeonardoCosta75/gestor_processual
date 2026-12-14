import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1000})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    pg.evaluate("atual.pecas=atual.pecas.filter(x=>x.id!='not_ofendido');atual.fn=atual.fn||{};atual.fn.ofe=[];ver()"); pg.wait_for_timeout(300)
    print('sem ofendido oculta:',pg.evaluate("oculta(atual,'not_ofendido')"))
    pg.evaluate("atual.fn.ofe=['5'];ver()"); pg.wait_for_timeout(300)
    print('com ofendido oculta:',pg.evaluate("oculta(atual,'not_ofendido')"), pg.evaluate("[...document.querySelectorAll('.fluxo *, aside *')].some(e=>e.children.length==0&&e.textContent.includes('notificação do ofendido'))"))
    pg.evaluate("abrirNovoAvulso()"); pg.wait_for_timeout(200)
    print(pg.evaluate("[...document.querySelectorAll('.av-op b')].map(x=>x.textContent).join('|')"))
    pg.evaluate("fechaModalPeca();abrirPeca('not_ofendido')"); pg.wait_for_timeout(300)
    print(pg.evaluate("(document.querySelector('[name=pessoa]')||{}).value"))
    pg.fill('[name=data]','2026-12-14'); pg.evaluate("document.querySelector('[name=quando]')&&(document.querySelector('[name=quando]').value='2026-12-16')"); pg.click('[data-ok]'); pg.wait_for_timeout(300)
    print(pg.evaluate("(document.querySelector('#modal-peca .erro')||{}).innerText||''"), pg.evaluate("atual.pecas.filter(x=>x.id=='not_ofendido').length"), pg.evaluate("ofePend(atual).length"))
