import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(300)
    print(pg.evaluate("""(()=>{const q=atual.pecas.find(x=>x.id=='not_alegacoes');return def('not_alegacoes')[5](contexto(atual,q),q.v).replace(/<[^>]+>/g,' ').replace(/\\s+/g,' ')})()"""))
    pg.evaluate("abrirPeca('not_alegacoes')"); pg.wait_for_timeout(2500)
    pg.screenshot(path=SAIDA+'/dxal.png')
