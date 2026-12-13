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

# 5) peça do anexo: some o aviso de "documento a ser juntado" quando o arquivo já foi enviado,
#    e o documento real aparece numa folha logo depois da folha de rosto
a = '<p class=\\"c\\"><small>(Documento a ser juntado nesta posição)</small></p>`}]'
a = '<br><p class="c"><small>(Documento a ser juntado nesta posição)</small></p>`}]'
rep(a, '${a.arq?\'\':\'<br><p class="c"><small>(Documento a ser juntado nesta posição)</small></p>\'}`}]')
rep("a.innerHTML=paginaSvg(L.rec[k],L.AW,L.AH);w.append(a)}});",
    "a.innerHTML=paginaSvg(L.rec[k],L.AW,L.AH);w.append(a)}\n"
    "  const an=ord[n].id=='anexo'?(s.anexos||[])[ord[n].k]:null;if(an&&an.arq){const d=document.createElement('article');d.className='folha-p pg-doc';d.setAttribute('onclick',`marcaAtual('${ord[n].uid}')`);d.innerHTML=`<iframe src=\"/api/anexos/${an.arq}\" title=\"${esc(an.nome)}\"></iframe>`;w.append(d)}});")
rep(".folha-p .l{text-align:left}",
    ".folha-p .l{text-align:left}\n.folha-p.pg-doc{padding:0;height:1123px;overflow:hidden}.folha-p.pg-doc::after{display:none}.folha-p.pg-doc iframe{display:block;width:100%;height:100%;border:0;background:#fff}")

open(dst, 'w', encoding='utf-8').write(s)
print('ok', len(s))
