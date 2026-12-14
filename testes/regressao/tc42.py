import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.evaluate("atual.tema='1';ver()")
    pg.evaluate("atual.pecas=atual.pecas.filter(x=>x.id!='relatorio'&&x.id!='enc_trabalhos'&&x.id!='remessa'&&x.id!='solucao');ver()")
    pg.evaluate("abrirPeca('relatorio')"); pg.wait_for_timeout(1500)
    T=lambda k: pg.evaluate("document.getElementById('n_p%s').innerText.replace(/\\s+/g,' ').slice(0,260)"%k)
    print('conc',pg.evaluate("document.querySelector('#modal-peca [name=conc]').value"))
    print('EXPO:',T('expo')); print('CONC:',T('concTxt'))
    pg.select_option('#modal-peca [name=conc]','nacid'); pg.wait_for_timeout(500)
    print('CONC nacid:',T('concTxt'))
    pg.select_option('#modal-peca [name=ind]','trans'); pg.wait_for_timeout(500)
    print('CONC trans:',T('concTxt'))
    pg.select_option('#modal-peca [name=conc]','livre'); pg.wait_for_timeout(500)
    print('CONC livre:',repr(T('concTxt')))
    pg.select_option('#modal-peca [name=conc]','acid'); pg.wait_for_timeout(500)
    # edit
    pg.click('#modal-peca #n_pconcTxt'); pg.keyboard.press('Control+End'); pg.keyboard.type(' EDITADO.')
    pg.select_option('#modal-peca [name=conc]','nacid'); pg.wait_for_timeout(500)
    print('dialog',pg.evaluate("!!document.getElementById('conf-ex')"))
    pg.screenshot(path=SAIDA+'/r42.png')
    pg.evaluate("document.querySelector('#conf-ex button:last-child').click()") if False else None
    pg.get_by_text('Cancelar').last.click(); pg.wait_for_timeout(300)
    pg.get_by_text('Gerar minuta').first.click(); pg.wait_for_timeout(1500)
    q=pg.evaluate("(()=>{const q=atual.pecas.find(x=>x.id=='relatorio');return q?def('relatorio')[5](contexto(atual,q),q.v).replace(/<[^>]+>/g,' ').replace(/\\s+/g,' ').slice(-900):'NAO GEROU'})()")
    print(q)
