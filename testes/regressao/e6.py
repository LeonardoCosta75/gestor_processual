import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
with sync_playwright() as p:
    b=p.chromium.launch(); g=b.new_page(viewport={'width':1400,'height':900}); e=[]; g.on('pageerror',lambda x:e.append(str(x)))
    g.goto(URL); g.evaluate("localStorage.clear()"); g.reload(); g.evaluate('exemplo()'); g.wait_for_timeout(500)
    g.click('.passo[data-id=portaria]'); g.wait_for_timeout(400); g.click('[aria-label="Editar peça"]'); g.wait_for_timeout(300)
    g.click('#edoc-f p >> nth=2'); g.keyboard.type(' XYZ'); g.click('#ed-salva'); g.wait_for_timeout(300)
    print('editado',g.evaluate("!!peca.htmlEd"))
    g.click('[aria-label="Editar peça"]'); g.click('#ed-rest'); g.wait_for_timeout(300); print('restaurado',g.evaluate("!peca.htmlEd"))
    g.click('[aria-label="Editar peça"]'); g.click('#ed-dados'); g.wait_for_timeout(500)
    g.evaluate('irAba(3)'); g.fill('#n_assunto','Assunto editado'); g.click('#nova >> text="Salvar alterações"'); g.wait_for_timeout(600)
    print(g.evaluate("db.sind[0].assunto"),e)
