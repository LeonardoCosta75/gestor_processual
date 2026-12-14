import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); e=[]
    g=b.new_page(viewport={'width':1366,'height':768}); g.on('pageerror',lambda x:e.append(str(x)))
    g.goto(URL); g.evaluate("localStorage.clear()"); g.reload(); g.evaluate('exemplo()')
    print(g.locator('nav .filho span').all_inner_texts())
    for t in ['IPM','Processo Administrativo','Sindicâncias']:
        g.click(f'nav >> text="{t}"'); g.wait_for_timeout(150); print(t,'|',g.inner_text('main')[:50].replace(chr(10),' '))
    g.click('nav >> text="IPM"'); g.screenshot(path=SAIDA+'/m1.png'); print(e)
