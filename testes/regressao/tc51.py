import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1000})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    pg.evaluate("document.querySelectorAll('#modal-peca').forEach(m=>m.innerHTML='')")
    for pid in ['diex_avulso','oficio_avulso','certidao','juntada_extra']:
        n=pg.evaluate("MODELOS_AV['%s'].length"%pid)
        for i in range(n):
            pg.evaluate("abrirModalPeca('%s')"%pid); pg.wait_for_timeout(150)
            mid=pg.evaluate("MODELOS_AV['%s'][%d].id"%(pid,i))
            pg.select_option('select[name=modelo]',mid); pg.wait_for_timeout(150)
            pg.fill('[name=data]','2026-12-14')
            if pid in('diex_avulso','oficio_avulso'):
                ok=pg.evaluate("[document.querySelector('[name=para]').value.length>0,document.getElementById('n_pcorpo').innerText.length>40,/\\{\\w+\\}/.test(document.getElementById('n_pcorpo').innerText)]")
            elif pid=='certidao': ok=pg.evaluate("[document.querySelector('[name=texto]').value,/\\{\\w+\\}/.test(document.querySelector('[name=texto]').value)]")
            else: ok=pg.evaluate("[document.querySelector('[name=docs]').value.split('\\n').length,/\\{\\w+\\}/.test(document.querySelector('[name=docs]').value)]")
            pg.click('[data-ok]'); pg.wait_for_timeout(250)
            err=pg.evaluate("(document.querySelector('#modal-peca .erro')||{}).innerText||''")
            print(pid,mid,ok,err)
            pg.evaluate("document.querySelectorAll('#modal-peca').forEach(m=>m.innerHTML='')")
    pg.screenshot(path=SAIDA+'/m1.png')
    print(pg.evaluate("atual.pecas.filter(x=>['diex_avulso','oficio_avulso','certidao','juntada_extra'].includes(x.id)).length"))
