import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    q="JSON.stringify([atual.tst,atual.pecas.filter(x=>['com_cmt','not_testemunha','not_ofendido'].includes(x.id)).map(x=>[x.id,x.v.tsel||x.v.pessoa]),PECAS.filter(x=>!oculta(atual,x[0])&&['not_testemunha','not_ofendido'].includes(x[0])).map(x=>x[0])])"
    print(pg.evaluate(q))
    pg.evaluate("atual.pecas=atual.pecas.filter(x=>x.id!='not_testemunha');ver();abrirModalPeca('not_testemunha')"); pg.wait_for_timeout(400)
    print('sel',pg.evaluate("document.querySelector('#modal-peca [name=pessoa]').value"))
    pg.fill('#modal-peca [name=data]','2026-09-04'); pg.fill('#modal-peca [name=quando]','2026-09-29')
    pg.click('#modal-peca [data-ok] >> nth=0'); pg.wait_for_timeout(1200)
    pg.screenshot(path=SAIDA+'/t_doc.png')
    print(pg.evaluate(q))
    # cobrir todas no com_cmt -> oculta
    pg.evaluate("atual.pecas=atual.pecas.filter(x=>x.id!='not_testemunha');atual.pecas.find(x=>x.id=='com_cmt').v.tsel=atual.tst.slice();ver()")
    print(pg.evaluate(q))
    pg.evaluate("abrirNovoAvulso()"); pg.wait_for_timeout(300)
    print(pg.evaluate("document.querySelector('#modal-peca').innerText.includes('notificação do ofendido')"))
