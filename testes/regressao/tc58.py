import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
import subprocess
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(accept_downloads=True)
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    print(pg.evaluate("atual.pecas.filter(x=>/^(not_|com_cmt)/.test(x.id)).map(x=>x.id+':'+x.num+':'+x.data).join(' | ')"))
    print('tst',pg.evaluate("atual.tst"), 'oculta',pg.evaluate("oculta(atual,'not_testemunha')"), 'tstNot',pg.evaluate("tstNot(atual)"))
    # remove existing not_testemunha pieces to simulate
    pg.evaluate("atual.pecas=atual.pecas.filter(x=>x.id!='not_testemunha');renumera(atual);ver()"); pg.wait_for_timeout(300)
    print('após remover: oculta',pg.evaluate("oculta(atual,'not_testemunha')"),'proxima',pg.evaluate("(proxPeca(atual)||[])[0]"))
    pg.evaluate("abrirPeca('not_testemunha')"); pg.wait_for_timeout(300)
    print(pg.evaluate("['pessoa','data','quando','hora'].map(n=>(document.querySelector('[name='+n+']')||{}).value)"), pg.evaluate("(atual.pecas.find(x=>x.id=='not_sindicado')||{}).data"))
    pg.click('[data-ok]'); pg.wait_for_timeout(300)
    print(pg.evaluate("(document.querySelector('#modal-peca .erro')||{}).innerText||''"))
    print(pg.evaluate("atual.pecas.filter(x=>/^(not_|com_cmt)/.test(x.id)).map(x=>x.id+':'+x.num+':'+x.data).join(' | ')"))
    # anexo NFD
    pg.evaluate("(()=>{const a=atual.pecas.find(x=>x.id=='anexo');if(a){(a.v.arqs=a.v.arqs||[])}})()")
