# Gera o HTML servido pelo Laravel a partir do protótipo (único arquivo).
import sys
src, dst = sys.argv[1], sys.argv[2]
s = open(src, encoding='utf-8').read()

def rep(a, b):
    global s
    assert s.count(a) == 1, (s.count(a), a[:80])
    s = s.replace(a, b)

# 1) token CSRF e estado vindo do servidor (antes dos demais scripts)
rep('<title>Gestão Processual - teste do MVP</title>',
    '<title>Gestão Processual</title>\n<meta name="csrf-token" content="@@CSRF@@">\n<script>window.__ESTADO__=/*@ESTADO*/null;</script>')

# 2) carregar do servidor em vez do localStorage
rep("try{const g=JSON.parse(localStorage.getItem('sindi'));if(g)Object.assign(db,g)}catch(e){}",
    "try{const g=window.__ESTADO__;if(g&&typeof g=='object')Object.assign(db,g)}catch(e){}")

# 3) gravar no servidor (fila: uma gravação por vez, na ordem)
rep("let semArmaz=false;let gravar=()=>{try{localStorage.setItem('sindi',JSON.stringify(db));semArmaz=false}catch(e){semArmaz=true}};",
    "let semArmaz=false,filaGrava=Promise.resolve();\n"
    "const tokenCsrf=()=>document.querySelector('meta[name=csrf-token]').content;\n"
    "let gravar=()=>{const corpo=JSON.stringify(db);filaGrava=filaGrava.then(()=>fetch('/api/estado',{method:'PUT',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':tokenCsrf()},body:corpo}).then(r=>{if(!r.ok)throw new Error(r.status);semArmaz=false}).catch(()=>{if(!semArmaz){semArmaz=true;try{alertar('Não foi possível gravar no servidor. Confira se o sistema está em execução e tente de novo.')}catch(e){}}}))};")
rep("if(semArmaz)alertar('Este navegador não está guardando os dados. Exporte um backup (ícone de download no menu) para não perder o trabalho.');",
    "if(semArmaz)alertar('Não foi possível gravar no servidor. Confira se o sistema está em execução e tente de novo.');")

# 4) anexos: enviar o arquivo ao servidor (disco) e guardar só a referência
rep("function addAnexos(inp){anxRec=false;for(const f of inp.files)rasc.anexos.push({orig:f.name,nome:f.name.replace(/\\.[^.]+$/,'')});inp.value='';renderAnexos()}",
    "async function addAnexos(inp){anxRec=false;const fs=[...inp.files];inp.value='';for(const f of fs){try{const fd=new FormData();fd.append('arquivo',f);const r=await fetch('/api/anexos',{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':tokenCsrf()},body:fd});if(!r.ok)throw new Error(r.status);const j=await r.json();rasc.anexos.push({orig:f.name,nome:f.name.replace(/\\.[^.]+$/,''),arq:j.id,mime:j.mime,tam:j.tamanho})}catch(e){alertar('Não foi possível enviar \"'+f.name+'\". Use PDF, JPG ou PNG.')}renderAnexos()}}")

# 4b) anexos de uma peça (ex.: DIEx de notificação): enviar ao servidor
rep("function addAnexosPeca(inp){for(const f of inp.files)pAnx.push({orig:f.name,nome:f.name.replace(/\\.[^.]+$/,'')});inp.value='';renderAnxPeca()}",
    "async function addAnexosPeca(inp){const fs=[...inp.files];inp.value='';for(const f of fs){try{const fd=new FormData();fd.append('arquivo',f);const r=await fetch('/api/anexos',{method:'POST',headers:{'Accept':'application/json','X-CSRF-TOKEN':tokenCsrf()},body:fd});if(!r.ok)throw new Error(r.status);const j=await r.json();pAnx.push({orig:f.name,nome:f.name.replace(/\\.[^.]+$/,''),arq:j.id,mime:j.mime,tam:j.tamanho})}catch(e){alertar('Não foi possível enviar \"'+f.name+'\". Use PDF, JPG ou PNG.')}renderAnxPeca()}}")

# 5) peça do anexo: some o aviso de "documento a ser juntado" quando o arquivo já foi enviado,
#    e o documento real aparece numa folha logo depois da folha de rosto
a = '<p class=\\"c\\"><small>(Documento a ser juntado nesta posição)</small></p>`}]'
a = '<br><p class="c"><small>(Documento a ser juntado nesta posição)</small></p>`}]'
rep(a, '${a.arq?\'\':\'<br><p class="c"><small>(Documento a ser juntado nesta posição)</small></p>\'}`}]')
rep("const ocu=anxPecaOculta(s,ord[n],ocS);for(let k=f[0];k<(ocu?f[0]:f[1]);k++){const a=document.createElement('article');a.className='folha-p pg-svg';",
    "const ocu=anxPecaOculta(s,ord[n],ocS),an=ord[n].id=='anexo'?(s.anexos||[])[ord[n].k]:null,com=!!(an&&an.arq)&&!ocu;for(let k=f[0];k<(com||ocu?f[0]:f[1]);k++){const a=document.createElement('article');a.className='folha-p pg-svg';")
rep("a.innerHTML=paginaSvg(L.rec[k],L.AW,L.AH);w.append(a)}});",
    "a.innerHTML=paginaSvg(L.rec[k],L.AW,L.AH);w.append(a)}\n  if(com)paginasAnexo(w,an,ord[n].uid,seq);((ord[n].v&&ord[n].v.anexos)||[]).filter(x=>x&&x.arq&&!ocS.has(x)).forEach(x=>paginasAnexo(w,x,ord[n].uid,seq))});")
# o anexo é mostrado direto na rolagem, página a página em A4 (PDF via pdf.js, imagem direta)
rep("function ajustaFolhas(){",
    """const PDFJS='https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/',anxCache={};
const pdfjsCarga=()=>window.pdfjsLib?Promise.resolve(window.pdfjsLib):(window.__pdfjsP||(window.__pdfjsP=new Promise((ok,no)=>{const sc=document.createElement('script');sc.src=PDFJS+'pdf.min.js';sc.onload=()=>{pdfjsLib.GlobalWorkerOptions.workerSrc=PDFJS+'pdf.worker.min.js';ok(pdfjsLib)};sc.onerror=()=>{window.__pdfjsP=null;no(new Error('pdfjs'))};document.head.append(sc)})));
const folhaDoc=(uid,html,cl='')=>{const d=document.createElement('article');d.className='folha-p pg-doc '+cl;d.setAttribute('onclick',`marcaAtual('${uid}')`);d.innerHTML=html;return d};
async function paginasAnexo(w,an,uid,seq){
 const url='/api/anexos/'+an.arq,ok=()=>seq==pintaSeq&&w.isConnected,tit=esc(an.nome||'Anexo');
 const ph=folhaDoc(uid,`<p class="pg-ld">Carregando o anexo "${tit}"…</p>`,'pg-ld');w.append(ph);
 const setPags=n=>{if(an.pags!=n){an.pags=n;try{if(typeof salvo=='function')salvo()}catch(e){}setTimeout(()=>{if(typeof pintaFolhas=='function')pintaFolhas()},0)}};
 const poe=urls=>{setPags(urls.length);if(!ph.isConnected)return;ph.replaceWith(...urls.map((u,i)=>folhaDoc(uid,`<img src="${u}" alt="${tit}, página ${i+1}">`)))};
 if(anxCache[an.arq]){poe(anxCache[an.arq]);return}
 if(/^image\\//.test(an.mime||'')){anxCache[an.arq]=[url];poe([url]);return}
 try{const lib=await pdfjsCarga(),doc=await lib.getDocument(url).promise,urls=[];
  for(let i=1;i<=doc.numPages;i++){if(!ok())return;const pg=await doc.getPage(i),v0=pg.getViewport({scale:1}),esc_=Math.max(1,Math.min(3,1588/Math.max(v0.width,v0.height))),v=pg.getViewport({scale:esc_}),cv=document.createElement('canvas');cv.width=Math.ceil(v.width);cv.height=Math.ceil(v.height);await pg.render({canvasContext:cv.getContext('2d'),viewport:v}).promise;urls.push(cv.toDataURL('image/jpeg',.92))}
  anxCache[an.arq]=urls;if(ok())poe(urls)}
 catch(e){if(!ok()||!ph.isConnected)return;ph.innerHTML=`<p class="pg-ld">Não foi possível exibir "${tit}" aqui. <a href="${url}" target="_blank" rel="noopener">Abrir o arquivo</a></p>`}}
function ajustaFolhas(){""")
rep(".folha-p .l{text-align:left}",
    ".folha-p .l{text-align:left}\n.folha-p.pg-doc{padding:0;height:1123px;overflow:hidden;display:flex;align-items:center;justify-content:center;background:#fff}.folha-p.pg-doc::after{display:none}.folha-p.pg-doc img{display:block;width:auto;height:auto;max-width:100%;max-height:100%}.folha-p.pg-doc.pg-ld{color:#666;font:14px/1.4 sans-serif;text-align:center;padding:40px}")

open(dst, 'w', encoding='utf-8').write(s)
print('ok', len(s))
