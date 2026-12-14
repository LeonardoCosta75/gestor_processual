import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page()
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(300)
    print(pg.evaluate("""(()=>{const q=atual.pecas.find(x=>x.id=='desp_alegacoes');return def('desp_alegacoes')[5](contexto(atual,q),q.v).replace(/<[^>]+>/g,' ').replace(/\\s+/g,' ')})()"""))
    print(pg.evaluate("""(()=>{const s={...atual,pecas:atual.pecas.filter(x=>!['inq_testemunha','inq_ofendido','cert_defesa'].includes(x.id))};const q=s.pecas.find(x=>x.id=='desp_alegacoes');return def('desp_alegacoes')[5](contexto(s,q),q.v).replace(/<[^>]+>/g,' ').replace(/\\s+/g,' ').slice(0,420)})()"""))
