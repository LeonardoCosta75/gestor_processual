import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
import sys
url=sys.argv[1] if len(sys.argv)>1 else URL
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(url); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(300)
    pg.evaluate("atual.tema='1';ver();abrirPeca('relatorio')"); pg.wait_for_timeout(3500)
    print(pg.evaluate("JSON.stringify(FLS)").__len__(),'fls ok')
    print(pg.evaluate("""(()=>{const q=atual.pecas.find(x=>x.id=='relatorio');return def('relatorio')[5](contexto(atual,q),q.v).replace(/<[^>]+>/g,' ').replace(/\\s+/g,' ')})()"""))
    print(pg.evaluate("""(()=>{const q=atual.pecas.find(x=>x.id=='relatorio');return [...document.querySelectorAll('[data-uid="'+q.uid+'"] .folha-p')].map(e=>[...e.querySelectorAll('text')].slice(0,2).map(t=>t.textContent).join('|'))})()"""))
    pg.screenshot(path=SAIDA+'/rel.png')
