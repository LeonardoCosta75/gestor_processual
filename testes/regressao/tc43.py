import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.evaluate("atual.tema='1';atual.pecas=atual.pecas.filter(x=>!['relatorio','enc_trabalhos','remessa','solucao'].includes(x.id));ver();abrirPeca('relatorio')"); pg.wait_for_timeout(3500)
    T=lambda: pg.evaluate("(()=>{const q=atual.pecas.find(x=>x.id=='relatorio');return def('relatorio')[5](contexto(atual,q),q.v).replace(/<[^>]+>/g,' ').replace(/\\s+/g,' ').match(/\\(fl[s]? [^)]*\\)/g).join(' ')})()")
    print('modal expo:',pg.evaluate("document.getElementById('n_pexpo').innerText.match(/\\(fl[s]? [^)]*\\)/g)"))
    pg.get_by_text('Gerar minuta').first.click(); pg.wait_for_timeout(1500)
    print('refs',pg.evaluate("JSON.stringify(atual.pecas.find(x=>x.id=='relatorio').v.flRef)"))
    print('antes ',T())
    pg.evaluate("atual.pecas.splice(5,0,{uid:999001,id:'juntada_extra',data:'2026-09-02',v:{docs:'x',anexos:[]},num:''});ordenaPecas(atual);ver()"); pg.wait_for_timeout(3500)
    print('depois',T())
