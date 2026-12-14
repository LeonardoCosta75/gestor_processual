import sys, os; sys.path.insert(0, os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')); from _comum import URL, SAIDA
from playwright.sync_api import sync_playwright
import subprocess,unicodedata
with sync_playwright() as p:
    b=p.chromium.launch(); pg=b.new_page(accept_downloads=True)
    pg.on('pageerror',lambda e:print('PE',e))
    pg.goto(URL); pg.wait_for_timeout(600)
    pg.evaluate("exemplo()"); pg.wait_for_timeout(500)
    nfd=unicodedata.normalize('NFD','Prontuário médico - ação.pdf')
    pg.evaluate("""(n)=>{const q=atual.pecas.find(x=>x.id=='not_sindicado');q.v.anexos=[{orig:n,nome:n,arq:'x1',tipo:'application/pdf'}];ver()}""",nfd); pg.wait_for_timeout(300)
    with pg.expect_download(timeout=30000) as d: pg.evaluate("baixarPdf(true)")
    path=d.value.path(); open('/tmp/o.pdf','wb').write(open(path,'rb').read())
