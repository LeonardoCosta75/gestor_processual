<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('titulo', 'Gestor processual')</title>
<style>
:root{--verde:#254d3e;--verde2:#2f6b57;--fundo:#eef2ef;--sup:#fff;--linha:#cfd8d3;--tinta:#16211c;--suave:#5b6a62;--erro:#b3261e;--ouro:#a9791c}
*{box-sizing:border-box}body{margin:0;font:15px/1.45 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--fundo);color:var(--tinta)}
header.topo{background:var(--verde);color:#fff;display:flex;gap:6px;align-items:center;padding:0 20px;height:52px}
header.topo b{margin-right:18px;font-size:16px}header.topo a{color:#dbe9e2;text-decoration:none;padding:8px 12px;border-radius:8px}header.topo a:hover,header.topo a.on{background:#ffffff22;color:#fff}
main{padding:20px;max-width:1500px;margin:0 auto}h1{margin:0 0 14px;font-size:22px}h2{font-size:17px;margin:18px 0 8px}
a{color:var(--verde2)}.card{background:var(--sup);border:1px solid var(--linha);border-radius:12px;padding:16px}
table{width:100%;border-collapse:collapse;background:var(--sup);border:1px solid var(--linha);border-radius:12px;overflow:hidden}th,td{text-align:left;padding:9px 12px;border-bottom:1px solid var(--linha);vertical-align:top}th{background:#e6ece8;font-size:13px}
tr.lnk:hover{background:#f3f7f4;cursor:pointer}
.btn{display:inline-block;background:var(--verde);color:#fff;border:0;border-radius:9px;padding:9px 16px;font:inherit;font-weight:600;cursor:pointer;text-decoration:none}.btn:hover{background:var(--verde2)}
.btn.sec{background:#fff;color:var(--tinta);border:1px solid var(--linha)}.btn.perigo{background:var(--erro)}.btn.mini{padding:4px 10px;font-size:13px}
label{display:block;font-weight:600;margin:0 0 4px;font-size:14px}input[type=text],input[type=date],input[type=number],select,textarea{width:100%;padding:9px 11px;border:1px solid var(--linha);border-radius:9px;font:inherit;background:#fff}
select[multiple]{min-height:110px}.campo{margin-bottom:14px}.linha{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(200px,1fr))}.dica{color:var(--suave);font-size:13px;margin:4px 0 0}
.erro{color:var(--erro);font-size:13px;margin:4px 0 0}.ok{background:#e0f1e8;border:1px solid #a9d3bd;padding:10px 14px;border-radius:10px;margin-bottom:14px}
.erros{background:#fbe9e7;border:1px solid #f0b8b2;padding:10px 14px;border-radius:10px;margin-bottom:14px;color:var(--erro)}
.chip{display:inline-block;background:#e6ece8;border-radius:999px;padding:2px 10px;font-size:12px;font-weight:600}
.rodape-form{position:sticky;bottom:0;background:var(--fundo);padding:12px 0;display:flex;gap:10px;justify-content:flex-end}
.show{display:grid;grid-template-columns:340px minmax(0,1fr);gap:18px;align-items:start}@media(max-width:900px){.show{display:block}}
.fluxo{background:var(--sup);border:1px solid var(--linha);border-radius:12px;padding:10px;position:sticky;top:10px;max-height:calc(100vh - 30px);overflow:auto}
.passo{display:block;text-decoration:none;color:inherit;border-radius:9px;padding:8px 10px;border:1px solid transparent}.passo:hover{background:#f3f7f4}.passo.on{border-color:var(--verde);background:#eaf3ee}.passo small{display:block;color:var(--suave)}
.passo.filho{margin-left:22px}.passo.pend b::after{content:' · pendente';color:var(--ouro);font-weight:600;font-size:12px}
.folha{width:794px;max-width:100%;margin:0 auto;background:#fff;color:#111;box-shadow:0 2px 14px #0003;padding:56px 70px 70px;font:12pt/1.4 "Times New Roman",Times,serif}
.folha h4{text-align:center;font-size:12pt;margin:0 0 6px}.folha p{margin:0 0 10px;text-align:justify}.folha .c{text-align:center}.folha .d{text-align:right}.folha .s6{margin-left:0}.folha .cab{text-align:center;font-weight:700;font-size:10pt;line-height:1.25;margin-bottom:22px}
.visor{width:100%;height:80vh;border:1px solid var(--linha);border-radius:10px;background:#fff;margin-top:14px}
.barra{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:12px}.barra .grow{flex:1}
.ed{border:1px solid var(--linha);border-radius:9px;background:#fff}.ed-b{display:flex;gap:6px;padding:6px;border-bottom:1px solid var(--linha);background:#f3f7f4}.ed-t{min-height:220px;padding:12px;font:12pt/1.4 "Times New Roman",serif;outline:none}.ed-t p{margin:0 0 .8em;text-align:justify}
</style>
</head>
<body>
<header class="topo">
  <b>Gestor processual</b>
  <a href="{{ route('sindicancias.index') }}" class="{{ request()->is('sindicancias*') ? 'on' : '' }}">Processos</a>
  <a href="{{ route('pessoas.index') }}" class="{{ request()->is('pessoas*') ? 'on' : '' }}">Partes no processo</a>
  <a href="{{ route('oms.index') }}" class="{{ request()->is('oms*') ? 'on' : '' }}">OMs</a>
</header>
<main>
  @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="erros"><b>Corrija antes de continuar:</b><ul style="margin:6px 0 0 18px;padding:0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('conteudo')
</main>
</body>
</html>
