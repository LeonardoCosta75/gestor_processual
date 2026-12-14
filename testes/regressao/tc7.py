import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(viewport={'width':1400,'height':1000})
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(800)
    res=pg.evaluate("""async()=>{const out=[];const s=atual;
      const lay=async h=>{const L=await montarPdf([h],'','',['x'],{layout:true});return L.rec.flat().filter(o=>o.k=='t').map(o=>o.t+'@'+Math.round(o.x)+','+Math.round(o.y)).join('|')};
      for(const pc of s.pecas){ let g;try{g=folha(s,pc)}catch(e){continue}
        peca=pc; delete pc.htmlEd; const A=await lay(g);
        editarTexto(); await new Promise(r=>setTimeout(r,80));
        const ed=document.getElementById('edoc-f');
        // força "alteração" para testar o caminho completo: insere e remove um espaço
        ed.dispatchEvent(new Event('input'));
        const sv=document.getElementById('ed-salva'); sv.click(); await new Promise(r=>setTimeout(r,80));
        out.push([pc.id,!!pc.htmlEd]);
        // simula edição real: reabre e salva forçando gravação
        peca=pc;editarTexto();await new Promise(r=>setTimeout(r,80));
        const f2=document.getElementById('edoc-f');f2.innerHTML=f2.innerHTML+'<p class="pc-n"><br></p>';
        document.getElementById('ed-salva').click();await new Promise(r=>setTimeout(r,80));
        const Bh=folha(s,pc).replace(/<br>$/,'');const B=await lay(Bh);
        out.push([pc.id,'layout',A==B]); if(A!=B){const a=A.split('|'),b2=B.split('|');const i=a.findIndex((x,k)=>x!=b2[k]);out.push(['  dif',a[i],b2[i],a.length,b2.length])}
        delete pc.htmlEd}
      return out}""")
    for r in res: print(r)
