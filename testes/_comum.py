"""Caminhos comuns dos testes: o protótipo e a pasta de saída (capturas de tela)."""
import os, pathlib, tempfile
RAIZ = pathlib.Path(__file__).resolve().parent.parent
URL = 'file://' + str(RAIZ / 'fonte' / 'sindicancia-teste.html')
SAIDA = os.environ.get('SAIDA_TESTES') or tempfile.gettempdir()
