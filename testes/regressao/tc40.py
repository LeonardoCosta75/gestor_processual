import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
import sys
url=sys.argv[1] if len(sys.argv)>1 else URL
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(url); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(300)
    print(pg.evaluate("atual.pecas.map(x=>x.id).join(',')"))
    pg.evaluate("abrirPeca('diex_prorrog')"); pg.wait_for_timeout(800)
    print('modal',pg.evaluate("!!document.querySelector('#modal-peca [name=motivo], #modal-peca .rich, #modal-peca [name=dias]')"))
    print(pg.evaluate("[...document.querySelectorAll('#modal-peca label')].map(l=>l.textContent.trim()).join(' | ')"))
    pg.screenshot(path=SAIDA+'/pr1.png')
    pg.evaluate("document.querySelector('#modal-peca [name=dias]').value='15'")
    pg.fill('#modal-peca [name=motivo]','a necessidade de aguardar resposta de pericia solicitada')
    print(pg.evaluate("document.querySelector('#modal-peca [name=data]').value"))
    pg.get_by_text('Gerar minuta').first.click(); pg.wait_for_timeout(1500)
    print('ERR',pg.evaluate("(document.querySelector('#modal-peca .erro,#modal-peca [role=alert]')||{}).innerText"))
    print(pg.evaluate("atual.pecas.map(x=>x.id+(x.num?':'+x.num:'')+':'+x.data).slice(12).join(', ')"))
    print(pg.evaluate("""(()=>{const q=atual.pecas.find(x=>x.id=='diex_prorrog');return q?def('diex_prorrog')[5](contexto(atual,q),q.v).replace(/<[^>]+>/g,' ').replace(/\\s+/g,' '):'nao gerou'})()"""))
    print(pg.evaluate("document.querySelector('.datas')&&document.querySelector('.datas').innerText.slice(0,200)"))
    pg.screenshot(path=SAIDA+'/pr2.png')
