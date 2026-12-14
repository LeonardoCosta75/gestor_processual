import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page()
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(300)
    js="""(()=>{const s=atual,o=[];const pd=id=>Object.fromEntries(def(id)[4].map(c=>[c[0],c[3]||(c[2]=='pessoa'?'4':c[4]||c[2]=='tipoinq'||c[2]=='temasel'?'':'Texto de exemplo.')]));
    const show=t=>o.push(t+': '+s.pecas.filter(p=>p.num||p.seq).map(p=>p.id+'@'+p.data+'='+(p.num||p.seq)).join(' '));
    // cria avulsos com datas fora de ordem
    let r=criar(s,'diex_avulso','2026-09-02',{...pd('diex_avulso')});o.push(typeof r=='string'?r:'diex ok');
    r=criar(s,'oficio_avulso','2026-09-20',{...pd('oficio_avulso')});o.push(typeof r=='string'?r:'of ok');
    r=criar(s,'oficio_avulso','2026-09-05',{...pd('oficio_avulso')});o.push(typeof r=='string'?r:'of2 ok');
    r=criar(s,'certidao','2026-09-06',{...pd('certidao')});o.push(typeof r=='string'?r:'cert ok');
    r=criar(s,'juntada_extra','2026-09-03',{...pd('juntada_extra')});o.push(typeof r=='string'?r:'jun ok');
    show('depois');
    return o})()"""
    try:
        for r in pg.evaluate(js): print(r)
    except Exception as e: print(str(e)[:400])
