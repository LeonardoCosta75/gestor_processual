import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); e=[]
    g=b.new_page(viewport={'width':1366,'height':768}); g.on('pageerror',lambda x:e.append(str(x)))
    g.goto(URL); g.evaluate("localStorage.clear()"); g.reload(); g.evaluate('exemplo()')
    g.click('nav >> text="Sindicâncias"'); g.wait_for_timeout(200)
    g.hover('.limpa-i'); g.wait_for_timeout(300); g.screenshot(path=SAIDA+'/l1.png',clip={'x':244,'y':0,'width':1122,'height':140})
    g.click('.limpa-i'); g.wait_for_timeout(200); print(g.evaluate("[!!atual,db.sind[0].pecas.length]"),g.locator('.limpa-i').count(),e)
    g.set_viewport_size({'width':390,'height':800}); g.select_option('main select','0'); g.wait_for_timeout(200); g.screenshot(path=SAIDA+'/l2.png',clip={'x':0,'y':0,'width':390,'height':200})
