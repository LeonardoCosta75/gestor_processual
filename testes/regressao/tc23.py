import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(400)
    print('ordem demo',pg.evaluate("atual.pecas.filter(x=>x.id.startsWith('inq_')).map(x=>x.id)"))
    print('ordem PECAS',pg.evaluate("PECAS.map(x=>x[0]).filter(x=>x.startsWith('inq_'))"))
    # processo sem tst/ofe/sdos, sem peças
    r=pg.evaluate("""(()=>{const s={...atual,pecas:[],tst:[],fn:{},sdos:[],sdo:''};return ['inq_sindicado','inq_testemunha','inq_ofendido'].map(i=>[i,oculta(s,i)])})()""")
    print('vazio',r)
    r=pg.evaluate("""(()=>{const s={...atual,pecas:[],tst:['4'],fn:{ofe:['5']},sdos:['3']};return ['inq_sindicado','inq_testemunha','inq_ofendido'].map(i=>[i,oculta(s,i)])})()""")
    print('cheio',r)
    pg.evaluate("atual.pecas=atual.pecas.filter(x=>!x.id.startsWith('inq_')&&!['cert_defesa'].includes(x.id));ver();abrirModalPeca('inq_ofendido')"); pg.wait_for_timeout(300)
    print('opcoes ofe',pg.evaluate("[...document.querySelectorAll('#modal-peca [name=pessoa] option')].map(o=>o.textContent)"))
    # texto por tipo
    for tp,pap in [('ofendido','inq_ofendido'),('denunciante','inq_ofendido')]:
        print(tp,pg.evaluate("(()=>{const c=contexto(atual,{id:'x'});return ''})()") or '')
    t=pg.evaluate("""(()=>{const d=def('inq_ofendido'),c=contexto(atual,{data:'2026-09-14',v:{}});const o={};for(const tp of ['ofendido','denunciante']){o[tp]=termoInq(c,{tipoInq:tp,pessoa:'5',perguntas:'a | b',inicio:'1',fim:'2'},'ofendido',pes('5')).replace(/<[^>]+>/g,' ').slice(0,700)}return o})()""")
    for k,v in t.items(): print(k,'::',v)
