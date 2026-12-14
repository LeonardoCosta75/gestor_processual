import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
import sys
url=sys.argv[1] if len(sys.argv)>1 else URL
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1100})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(url); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(300)
    pg.evaluate("sincAnexos(atual);ordenaPecas(atual);atual.pecas.filter(x=>x.id=='inq_testemunha').forEach(q=>{q.v.perguntas=q.v.perguntas+'\\n'+Array.from({length:30},(_,i)=>'pergunta '+i+' | '+'resposta longa '.repeat(12)).join('\\n')});ver();abrirPeca('inq_testemunha')"); pg.wait_for_timeout(2500)
    print(pg.evaluate("(()=>{const q=atual.pecas.find(x=>x.id=='inq_testemunha');return ['pecas',atual.pecas.length,'wrappers',document.querySelectorAll('#folhas .pagina-w').length,'anexo',atual.pecas.filter(x=>x.id=='anexo').length,'paginas do termo',document.querySelectorAll('[data-uid=\"'+q.uid+'\"] .folha-p.pg-svg').length]})()"))
