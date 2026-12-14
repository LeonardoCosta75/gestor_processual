import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1000})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("ir('Temas')"); pg.wait_for_timeout(400)
    pg.screenshot(path=SAIDA+'/th_lista.png')
    pg.evaluate("abrirTema(1)"); pg.wait_for_timeout(300); pg.evaluate("abaTema(1)"); pg.screenshot(path=SAIDA+'/th_modal.png')
    pg.evaluate("fechaModalPeca();ir('Painel')"); 
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    print(pg.evaluate("JSON.stringify([db.temas.map(t=>t.nome),atual.tema])"))
    pg.evaluate("atual.tema='1';atual.sdos=['3'];atual.tst=['4','5'];ver();abrirModalPeca('inq_testemunha')"); pg.wait_for_timeout(400)
    print(pg.evaluate("document.querySelector('#modal-peca [name=perguntas]').value.split('\\n').slice(0,3)"))
    pg.screenshot(path=SAIDA+'/th_peca.png')
    # preencher respostas
    pg.evaluate("const f=document.querySelector('#modal-peca form');f.elements['perguntas'].value=f.elements['perguntas'].value.split('\\n').map(l=>l.replace(/\\|\\s*$/,'| resposta fictícia')).join('\\n');f.elements['pessoa'].value='5';f.elements['data'].value='2026-09-14';f.elements['inicio'].value='11:00';f.elements['fim'].value='11:35'")
    pg.check('#modal-peca input[name=sdop] >> nth=0')
    pg.click('#modal-peca [data-ok] >> nth=0'); pg.wait_for_timeout(1500)
    print(pg.evaluate("document.querySelector('#modal-peca .erro')&&document.querySelector('#modal-peca .erro').textContent"))
    pg.screenshot(path=SAIDA+'/th_termo.png')
    pg.evaluate("document.querySelector('#folhas').scrollTop=0")
    el=pg.query_selector('#folhas'); 
    pg.evaluate("(()=>{const u=peca.uid;const e=[...document.querySelectorAll('.pg-svg')];window.__n=e.length})()")
    n=pg.evaluate("document.querySelectorAll('[data-uid=\"'+peca.uid+'\"] .folha-p').length")
    print('paginas',n)
    print(pg.evaluate("(()=>{const e=[...document.querySelectorAll('[data-uid=\"'+peca.uid+'\"] .folha-p')];return e[e.length-1].innerText||[...e[e.length-1].querySelectorAll('text')].map(t=>t.textContent).join(' ')})()")[:900])
    els=pg.query_selector_all('[data-uid="%s"] .folha-p'%pg.evaluate("peca.uid"))
    els[-1].scroll_into_view_if_needed(); els[-1].screenshot(path=SAIDA+'/th_ult.png')
    # envolvidos com tema
    pg.evaluate("editarEnv()"); pg.wait_for_timeout(400)
    print(pg.evaluate("[...document.querySelectorAll('#nova select[name=tema] option')].map(o=>o.textContent)"))
    pg.select_option('#nova select[name=tema]','1')
    pg.screenshot(path=SAIDA+'/th_env.png')
    pg.evaluate("voltarTela&&0")
