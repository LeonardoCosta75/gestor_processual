@extends('layouts.app')
@section('titulo', $s->exists ? 'Editar portaria' : 'Nova portaria')
@section('conteudo')
<h1>{{ $s->exists ? 'Editar portaria' : 'Nova portaria' }}</h1>
@php
  $v = fn($k, $d = '') => old($k, $s->$k ?? $d);
  $sel = fn($campo) => collect(old($campo, $ids[$campo] ?? []))->map(fn($x) => (int) $x)->all();
@endphp
<form method="post" enctype="multipart/form-data" action="{{ $s->exists ? route('sindicancias.update', $s) : route('sindicancias.store') }}" id="f">
  @csrf @if($s->exists) @method('PUT') @endif

  <div class="card">
    <h2 style="margin-top:0">Dados da portaria</h2>
    <div class="campo"><label for="om_id">Organização Militar *</label>
      <select name="om_id" id="om_id"><option value="">Selecione</option>
        @foreach($oms as $o)<option value="{{ $o->id }}" @selected((int) $v('om_id', $oms->count() == 1 ? $oms[0]->id : '') === $o->id)>{{ $o->rotulo() }}</option>@endforeach
      </select>
      @if($oms->isEmpty())<p class="erro">Cadastre uma OM em “OMs” antes de criar a portaria.</p>@endif
    </div>
    <div class="linha">
      <div class="campo"><label for="ptipo">Tipo *</label>
        <select name="ptipo" id="ptipo">@foreach(config('sindicancia.tipos') as $k => $n)<option value="{{ $k }}" @selected($v('ptipo', 'Sind') === $k)>{{ $k }} · {{ $n }}</option>@endforeach</select></div>
      <div class="campo"><label for="numero">Número *</label><input type="text" name="numero" id="numero" value="{{ $v('numero') }}" placeholder="019"></div>
      <div class="campo"><label for="data">Data *</label><input type="date" name="data" id="data" value="{{ $v('data') }}"></div>
      <div class="campo"><label for="nup">NUP *</label><input type="text" name="nup" id="nup" value="{{ $v('nup') }}" placeholder="00000.000000/0000-00"></div>
      <div class="campo"><label for="secao">Seção *</label><input type="text" name="secao" id="secao" value="{{ $v('secao') }}" placeholder="Ex.: Seção de Justiça"></div>
    </div>
    <div class="campo"><label for="assunto">Assunto *</label><input type="text" name="assunto" id="assunto" value="{{ $v('assunto') }}" placeholder="Ex.: Instauração de sindicância"></div>
  </div>

  <div class="card" style="margin-top:14px">
    <h2 style="margin-top:0">Partes</h2>
    <div class="linha">
      <div class="campo"><label for="aut_id">Autoridade instauradora *</label>
        <select name="aut_id" id="aut_id"><option value="">Selecione</option>
          @foreach($pessoas->filter(fn($p) => $p->tem('aut') || (int) $v('aut_id') === $p->id) as $p)<option value="{{ $p->id }}" @selected((int) $v('aut_id') === $p->id)>{{ $p->rotulo() }}{{ $p->cargo ? ' — ' . $p->cargo : '' }}</option>@endforeach
        </select><p class="dica">Só aparecem pessoas designadas como autoridade instauradora no cadastro.</p></div>
      <div class="campo"><label for="sdt_id">Sindicante *</label>
        <select name="sdt_id" id="sdt_id"><option value="">Selecione</option>
          @foreach($pessoas->filter(fn($p) => $p->tem('sdt') || (int) $v('sdt_id') === $p->id) as $p)<option value="{{ $p->id }}" @selected((int) $v('sdt_id') === $p->id)>{{ $p->rotulo() }}</option>@endforeach
        </select></div>
    </div>
    <div class="linha">
      @foreach($funcoes as $k => $nome)
        <div class="campo"><label for="{{ $k }}">{{ $nome }}{{ $k === 'sdos' ? '' : ' (opcional)' }}</label>
          <select name="{{ $k }}[]" id="{{ $k }}" multiple>
            @foreach($pessoas as $p)<option value="{{ $p->id }}" @selected(in_array($p->id, $sel($k), true))>{{ $p->rotulo() }}</option>@endforeach
          </select><p class="dica">Segure Ctrl (ou Cmd) para marcar mais de um.</p></div>
      @endforeach
    </div>
    <a href="{{ route('pessoas.create') }}" target="_blank">+ Cadastrar nova pessoa</a> (depois recarregue esta página)
  </div>

  <div class="card" style="margin-top:14px">
    <h2 style="margin-top:0">Teor e objeto</h2>
    <p class="dica">O texto padrão e o objeto são montados com os dados cadastrados e atualizados enquanto você não editar à mão.</p>
    <div class="campo"><label>Teor da portaria</label>
      <div class="ed"><div class="ed-b">
        <button type="button" class="btn sec mini" data-c="bold"><b>N</b></button><button type="button" class="btn sec mini" data-c="italic"><i>I</i></button><button type="button" class="btn sec mini" data-c="underline"><u>S</u></button>
        <span class="grow" style="flex:1"></span><button type="button" class="btn sec mini" id="restaura">Restaurar texto padrão</button></div>
        <div class="ed-t" id="editor" contenteditable="true">{!! $v('texto') !!}</div></div>
      <textarea name="texto" id="texto" hidden></textarea></div>
    <div class="campo"><label for="objeto">Objeto</label><textarea name="objeto" id="objeto" rows="3">{{ $v('objeto') }}</textarea></div>
  </div>

  <div class="card" style="margin-top:14px">
    <h2 style="margin-top:0">Anexos da portaria</h2>
    <p class="dica">PDF, JPG ou PNG. Os arquivos ficam guardados no disco desta máquina (pasta storage/app/private/anexos), na ordem em que você os inserir. Dê a cada um o nome que deve aparecer na portaria.</p>
    @if($s->exists && $s->anexos->count())
      <p><b>Já anexados:</b> {{ $s->anexos->count() }} (gerencie na tela do processo)</p>
    @endif
    <input type="file" id="arquivos" name="arquivos[]" multiple accept=".pdf,.jpg,.jpeg,.png">
    <div id="nomes" style="margin-top:10px"></div>
  </div>

  <div class="rodape-form">
    <a class="btn sec" href="{{ $s->exists ? route('sindicancias.show', $s) : route('sindicancias.index') }}">Cancelar</a>
    <button class="btn" type="submit">{{ $s->exists ? 'Salvar alterações' : 'Salvar' }}</button>
  </div>
</form>

<script>
(() => {
  const ed = document.getElementById('editor'), tx = document.getElementById('texto'), ob = document.getElementById('objeto');
  const plano = h => { const d = document.createElement('div'); d.innerHTML = h; return d.textContent.replace(/\s+/g, ' ').trim(); };
  let textoManual = {{ $s->exists && !$s->texto_auto ? 'true' : 'false' }}, objetoManual = {{ $s->exists && !$s->objeto_auto ? 'true' : 'false' }};
  let ultimoModelo = {{ $s->exists && $s->texto_auto ? 'true' : 'false' }} ? ed.innerHTML : '';

  document.querySelectorAll('[data-c]').forEach(b => b.addEventListener('mousedown', e => { e.preventDefault(); document.execCommand(b.dataset.c); }));

  async function modelo(forcar) {
    const corpo = { ptipo: document.getElementById('ptipo').value, sdos: [...document.getElementById('sdos').selectedOptions].map(o => o.value) };
    const r = await fetch('{{ route('sindicancias.modelo') }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: JSON.stringify(corpo) });
    if (!r.ok) return;
    const j = await r.json();
    if (forcar || !textoManual) { ed.innerHTML = j.texto; ultimoModelo = j.texto; textoManual = false; }
    if (forcar || !objetoManual) { ob.value = j.objeto; objetoManual = false; }
  }
  ed.addEventListener('input', () => { if (plano(ed.innerHTML) !== plano(ultimoModelo)) textoManual = true; });
  ob.addEventListener('input', () => { objetoManual = true; });
  ['ptipo', 'sdos'].forEach(id => document.getElementById(id).addEventListener('change', () => modelo(false)));
  document.getElementById('restaura').addEventListener('click', () => modelo(true));
  if (!ed.innerHTML.trim()) modelo(false);

  document.getElementById('f').addEventListener('submit', () => { tx.value = ed.innerHTML; });

  const arq = document.getElementById('arquivos'), nomes = document.getElementById('nomes');
  arq.addEventListener('change', () => {
    nomes.innerHTML = '';
    [...arq.files].forEach((f, i) => {
      const d = document.createElement('div'); d.className = 'campo';
      d.innerHTML = '<label>' + (i + 1) + ') Nome na portaria</label><input type="text" name="nomes[' + i + ']">';
      d.querySelector('input').value = f.name.replace(/\.[^.]+$/, '');
      nomes.append(d);
    });
  });
})();
</script>
@endsection
