@extends('layouts.app')
@section('titulo', 'Portaria ' . $s->numeroCompleto())
@section('conteudo')
<div class="barra">
  <h1 class="grow">Portaria nº {{ $s->numeroCompleto() }}</h1>
  <a class="btn sec" href="{{ route('sindicancias.index') }}">Voltar</a>
  <a class="btn sec" href="{{ route('sindicancias.edit', $s) }}">Editar portaria</a>
  <form method="post" action="{{ route('sindicancias.destroy', $s) }}" onsubmit="return confirm('Apagar o processo e todos os anexos do disco?')">@csrf @method('DELETE')<button class="btn perigo" type="submit">Apagar</button></form>
</div>

<div class="card" style="margin-bottom:14px">
  <b>NUP:</b> {{ $s->nup }} · <b>Sindicante:</b> {{ $s->sdt->rotulo() }} · <b>Sindicado(s):</b> {{ $s->daFuncao('sdos')->map->rotulo()->join('; ') ?: '—' }}
  @if($prazo)<br><b>Recebida em:</b> {{ \App\Support\Datas::br($s->receb) }} · <b>Abertura:</b> {{ \App\Support\Datas::br(\App\Support\Pecas::dataAbertura($s->receb)) }} · <b>Conclusão (30 dias corridos):</b> {{ \App\Support\Datas::br($prazo) }}@endif
  <br><b>Objeto:</b> {{ $s->objeto }}
</div>

<div class="show">
  <nav class="fluxo" aria-label="Peças do processo">
    <b style="display:block;padding:6px 10px">1. Abertura da sindicância</b>
    @foreach($itens as $i)
      <a class="passo {{ !empty($i['filho']) ? 'filho' : '' }} {{ $i['id'] === $item['id'] ? 'on' : '' }} {{ $i['pronta'] ? '' : 'pend' }}" href="{{ route('sindicancias.show', [$s, 'p' => $i['id']]) }}">
        <b>{{ $i['titulo'] }}</b><small>{{ $i['estado'] }}</small>
      </a>
    @endforeach
    <p class="dica" style="padding:6px 10px">As demais peças (despacho, notificações, inquirições…) entram nas próximas fases.</p>
  </nav>

  <section>
    <div class="barra"><h2 class="grow" style="margin:0">{{ $item['id'] === 'capa' ? 'Autos' : preg_replace('/^\d+\) /', '', $item['titulo']) }}@if(!empty($item['anexo'])) <span class="chip">Anexo {{ $item['k'] + 1 }}</span>@endif</h2></div>

    @if(!$item['pronta'])
      <div class="card">
        <p><b>Termo de abertura</b> — informe a data de recebimento da portaria. O termo é datado no 1º dia útil após o recebimento, e a Juntada é gerada junto, com a mesma data.</p>
        <form method="post" action="{{ route('sindicancias.abertura', $s) }}" style="display:flex;gap:10px;align-items:end;flex-wrap:wrap">
          @csrf
          <div class="campo" style="margin:0"><label for="receb">Data de recebimento *</label><input type="date" id="receb" name="receb" value="{{ old('receb') }}"></div>
          <button class="btn" type="submit">Gerar termo de abertura e juntada</button>
        </form>
      </div>
    @else
      <div class="folha">
        @foreach(preg_split('/\R/', (string) $s->om->cabecalho, -1, PREG_SPLIT_NO_EMPTY) as $l)
          @if($loop->first)<div class="cab">@endif{{ $l }}<br>@if($loop->last)</div>@endif
        @endforeach
        {!! $html !!}
      </div>

      @if(!empty($item['anexo']))
        @php $a = $item['anexo']; @endphp
        <div class="barra" style="margin-top:14px">
          <form method="post" action="{{ route('anexos.update', $a) }}" style="display:flex;gap:8px;flex:1;min-width:260px">@csrf @method('PUT')<input type="text" name="nome" value="{{ $a->nome }}" aria-label="Nome na portaria"><button class="btn sec mini" type="submit">Renomear</button></form>
          <form method="post" action="{{ route('anexos.mover', $a) }}">@csrf<input type="hidden" name="dir" value="cima"><button class="btn sec mini" type="submit" @disabled($item['k'] === 0)>↑ Subir</button></form>
          <form method="post" action="{{ route('anexos.mover', $a) }}">@csrf<input type="hidden" name="dir" value="baixo"><button class="btn sec mini" type="submit" @disabled($item['k'] === $s->anexos->count() - 1)>↓ Descer</button></form>
          <a class="btn sec mini" href="{{ route('anexos.arquivo', $a) }}" target="_blank">Abrir em outra aba</a>
          <form method="post" action="{{ route('anexos.destroy', $a) }}" onsubmit="return confirm('Remover este anexo?')">@csrf @method('DELETE')<button class="btn perigo mini" type="submit">Remover</button></form>
        </div>
        <p class="dica">{{ $a->nome_original }} · {{ $a->tamanhoLegivel() }}</p>
        @if($a->ehPdf())
          <iframe class="visor" src="{{ route('anexos.arquivo', $a) }}" title="{{ $a->nome }}"></iframe>
        @else
          <img src="{{ route('anexos.arquivo', $a) }}" alt="{{ $a->nome }}" style="max-width:100%;margin-top:14px;border:1px solid var(--linha);border-radius:10px;background:#fff">
        @endif
      @endif
    @endif

    <div class="card" style="margin-top:18px">
      <b>Adicionar anexos à portaria</b>
      <form method="post" enctype="multipart/form-data" action="{{ route('anexos.store', $s) }}" id="fa" style="margin-top:8px">
        @csrf
        <input type="file" name="arquivos[]" id="arq" multiple accept=".pdf,.jpg,.jpeg,.png">
        <div id="nm" style="margin-top:8px"></div>
        <button class="btn" type="submit" style="margin-top:8px">Guardar anexos</button>
      </form>
    </div>
  </section>
</div>
<script>
(() => {
  const a = document.getElementById('arq'), n = document.getElementById('nm');
  a.addEventListener('change', () => {
    n.innerHTML = '';
    [...a.files].forEach((f, i) => { const d = document.createElement('div'); d.className = 'campo'; d.innerHTML = '<label>' + (i + 1) + ') Nome na portaria</label><input type="text" name="nomes[' + i + ']">'; d.querySelector('input').value = f.name.replace(/\.[^.]+$/, ''); n.append(d); });
  });
})();
</script>
@endsection
