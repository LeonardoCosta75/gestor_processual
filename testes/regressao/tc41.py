import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page()
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()")
    for ind,d in [('nao',''),('crimm',''),('trans','art. 10'),('outro','crime de peculato')]:
        print(ind, pg.evaluate("""([ind,d])=>{const q=atual.pecas.find(x=>x.id=='relatorio');q.v.conc='acid';q.v.ind=ind;q.v.indic=d;return def('relatorio')[5](contexto(atual,q),q.v).match(/Em face do exposto.*?<\\/p>/)[0].replace(/\\s+/g,' ').slice(0,330)}""",[ind,d]))
    pg.evaluate("abrirPeca('relatorio')"); pg.wait_for_timeout(1500)
    print(pg.evaluate("[...document.querySelectorAll('#modal-peca label')].map(l=>l.textContent.trim().slice(0,40)).join(' | ')"))
