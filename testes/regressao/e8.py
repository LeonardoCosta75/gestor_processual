import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
STUB="""window.Vue={createApp:o=>({mount(h){const v=o.render();const pr=v.props;h.innerHTML='<div class="ql-toolbar ql-snow"><span>B I U</span></div><div class="ql-container ql-snow"><div class="ql-editor" contenteditable="true">'+pr.content+'</div></div>';const ed=h.querySelector('.ql-editor');ed.addEventListener('input',()=>pr['onUpdate:content'](ed.innerHTML))},unmount(){}}),ref:v=>({value:v}),h:(c,p)=>({props:p})};window.VueQuill={QuillEditor:{}};"""
with sync_playwright() as p:
    b=p.chromium.launch()
    for modo in ['quill','fallback']:
        e=[]; g=b.new_page(viewport={'width':1500,'height':900}); g.on('pageerror',lambda x:e.append(str(x)))
        if modo=='quill': g.add_init_script(STUB)
        g.goto(URL); g.evaluate("localStorage.clear()"); g.reload(); g.evaluate('exemplo()'); g.wait_for_timeout(500)
        for pid in ['capa','abertura','portaria','juntada']:
            g.click(f'.passo[data-id={pid}]'); g.wait_for_timeout(300)
            g.click('[aria-label="Editar peça"]'); g.wait_for_timeout(300)
            sel='#edoc .ql-editor' if modo=='quill' else '#edoc-f'
            g.click(sel+' p >> nth=1'); g.keyboard.type(' [CORRIGIDO]')
            if modo=='quill': g.evaluate("document.querySelector('#edoc .ql-editor').dispatchEvent(new Event('input'))")
            if pid=='portaria': g.screenshot(path=f'/tmp/ed_{modo}.png')
            g.click('#ed-salva'); g.wait_for_timeout(300)
            ok=g.evaluate("document.body.innerText.includes('[CORRIGIDO]')"); h=g.evaluate("peca.htmlEd.startsWith(topo(atual))&&peca.htmlEd.includes('Brasão')")
            print(modo,pid,ok,h)
        print(e)
