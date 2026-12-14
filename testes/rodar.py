#!/usr/bin/env python3
"""Roda os testes do projeto.

  python3 testes/rodar.py            # asserções (pytest) + regressão
  python3 testes/rodar.py --rapido   # só as asserções
Os scripts de testes/regressao/ são verificações de fumaça: abrem o protótipo,
exercitam uma tela ou fluxo e falham se houver erro de JavaScript ou exceção.
"""
import pathlib, re, subprocess, sys

AQUI = pathlib.Path(__file__).resolve().parent
RAIZ = AQUI.parent
ok = True

print('== Asserções (pytest) ==')
r = subprocess.run([sys.executable, '-m', 'pytest', str(AQUI / 'test_nucleo.py'), '-q', '-p', 'no:cacheprovider'], cwd=AQUI)
ok &= r.returncode == 0

if '--rapido' not in sys.argv:
    print('\n== Regressão (erros de JavaScript) ==')
    falhas = []
    scripts = sorted((AQUI / 'regressao').glob('*.py'))
    for s in scripts:
        try:
            r = subprocess.run([sys.executable, str(s)], cwd=AQUI / 'regressao', capture_output=True, text=True, timeout=180)
            saida = r.stdout + r.stderr
            ruins = [l for l in saida.splitlines() if re.search(r'Traceback|^PE |Error', l)]
        except subprocess.TimeoutExpired:
            ruins = ['Timeout']
        print(('  ok   ' if not ruins else '  FALHA ') + s.name + ('' if not ruins else ' -> ' + ruins[0][:120]))
        if ruins:
            falhas.append(s.name)
    print(f'\n{len(scripts) - len(falhas)}/{len(scripts)} scripts de regressão sem erros')
    ok &= not falhas

sys.exit(0 if ok else 1)
