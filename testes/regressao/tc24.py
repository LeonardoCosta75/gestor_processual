import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1500,'height':950})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    pg.evaluate("sincAnexos(atual);ordenaPecas(atual);ver();abrirPeca('portaria')"); pg.wait_for_timeout(500)
    print(pg.inner_text('.fluxo-s .aviso'), '|', pg.inner_text('#pg-info'))
    print('n anexo no DOM',pg.evaluate("document.querySelectorAll('#folhas .pagina-w').length"), pg.evaluate("atual.pecas.filter(x=>x.id=='anexo').length"))
    pg.click('#pg-seg'); pg.wait_for_timeout(2500)
    print('apos seguinte:',pg.inner_text('#pg-info'))
    pg.click('#pg-ant'); pg.wait_for_timeout(2500); print('volta:',pg.inner_text('#pg-info'))
    pg.evaluate("marcaAtual(atual.pecas.find(x=>x.id=='anexo').uid,false)"); print('anexo:',pg.inner_text('#pg-info'), pg.evaluate("document.getElementById('pg-seg').disabled"))
