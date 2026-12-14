import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    pg.evaluate("(()=>{const a=atual.anexos[0];atual.anexos=[a,{...a},{orig:'outro.pdf',nome:'outro'}];sincAnexos(atual);const d=atual.pecas.find(x=>x.id=='not_sindicado');d.v.anexos=[{...a},{orig:'novo.pdf',nome:'novo'}];ver()})()"); pg.wait_for_timeout(4000)
    print(pg.evaluate("JSON.stringify(atual.pecas.filter(x=>x.id=='anexo').map(p=>[p.k,anxPecaOculta(atual,p)]))"))
    print(pg.evaluate("(()=>{const oc=anxOcultos(atual);const d=atual.pecas.find(x=>x.id=='not_sindicado');return JSON.stringify(d.v.anexos.map(a=>oc.has(a)))})()"))
    print(pg.evaluate("(()=>{const w=paginasW();return atual.pecas.map((p,i)=>p.id+':'+w[i].querySelectorAll('.folha-p').length).slice(0,9).join(' ')})()"))
    print(pg.evaluate("JSON.stringify(atual.pecas.filter(x=>x.id=='anexo').map(p=>FLS[p.uid]))"))
    print(pg.evaluate("def('not_sindicado')[5](contexto(atual,atual.pecas.find(x=>x.id=='not_sindicado')),atual.pecas.find(x=>x.id=='not_sindicado').v).replace(/<[^>]+>/g,' ').match(/Anexos:.{0,80}/)"))
