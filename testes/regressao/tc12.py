import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1000})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.on('dialog',lambda d:d.accept())
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    # 1) um sindicado + 2 testemunhas + anexos
    print(pg.evaluate("""()=>{const s=atual;db.pes.find(x=>x.id==3).secao='Seção de Serviços Gerais da Divisão Administrativa';s.tst=['4','5'];s.sdos=['3'];
      s.pecas=s.pecas.filter(x=>x.id!='not_sindicado');
      const r=criar(s,'not_sindicado','2026-09-04',{quando:'2026-09-29',hora:'14:00',local:'na Assessoria de Pessoal do Gabinete',thora:'10:00',tinter:'60',docs:'cópia do prontuário',anexos:[{nome:'Cópia da Portaria nº 019',orig:'a.pdf'},{nome:'DIEx nº 6422',orig:'b.pdf'},{nome:'Cópia da página 2034',orig:'c.pdf'}]});
      if(typeof r=='string')return r;peca=r;ver();return 'ok'}"""))
    pg.wait_for_timeout(1800)
    pg.evaluate('document.querySelector("[data-uid=\'"+peca.uid+"\']").scrollIntoView()');pg.wait_for_timeout(400)
    pg.screenshot(path=SAIDA+'/a_diex.png',clip={'x':600,'y':170,'width':780,'height':830})
    # 2) sem sindicado
    print(pg.evaluate("""()=>{const s=atual;s.sdos=[];s.sdo=null;ver();return [...document.querySelectorAll('.fx .passo')].map(b=>b.dataset.id).filter(Boolean).join(',')}"""))
    pg.wait_for_timeout(500)
    print(pg.evaluate("document.querySelector('.fx').parentElement.querySelector('.aviso').textContent"))
    # 3) tentar gerar peças sem sindicado
    print(pg.evaluate("""()=>{const s=atual,out=[];for(const id of ['relatorio','enc_trabalhos','solucao','inq_testemunha','enc_instrucao','remessa']){try{const p={uid:1,id,data:'2026-10-01',v:{},num:'001'};const h=def(id)[5](contexto(s,p),{pessoa:'4',resultado:'x',dilig:'x'});out.push(id+':ok')}catch(e){out.push(id+':ERR '+e.message)}}return out.join(' | ')}"""))
