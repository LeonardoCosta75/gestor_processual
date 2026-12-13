@extends('layouts.app')
@section('titulo', $p->exists ? 'Editar pessoa' : 'Nova pessoa')
@section('conteudo')
@php $v = fn($k, $d = '') => old($k, $p->$k ?? $d); $habs = old('habs', $p->habs ?? []); @endphp
<h1>{{ $p->exists ? 'Editar pessoa' : 'Nova pessoa' }}</h1>
<form method="post" action="{{ $p->exists ? route('pessoas.update', $p) : route('pessoas.store') }}" class="card">
  @csrf @if($p->exists) @method('PUT') @endif
  <div class="campo"><label>Tipo</label>
    <label style="display:inline;font-weight:400"><input type="radio" name="tipo" value="militar" @checked($v('tipo', 'militar') === 'militar')> Militar</label>
    &nbsp; <label style="display:inline;font-weight:400"><input type="radio" name="tipo" value="civil" @checked($v('tipo') === 'civil')> Civil</label></div>
  <div class="linha">
    <div class="campo"><label for="posto">Posto ou graduação</label><input type="text" name="posto" id="posto" value="{{ $v('posto') }}" list="postos" placeholder="Ex.: Cel, S Ten, Sd">
      <datalist id="postos">@foreach(['Gen Ex','Gen Div','Gen Bda','Cel','TC','Maj','Cap','1º Ten','2º Ten','Asp','S Ten','1º Sgt','2º Sgt','3º Sgt','Cb','Sd','Sr','Sra'] as $x)<option value="{{ $x }}">@endforeach</datalist></div>
    <div class="campo"><label for="nome">Nome completo *</label><input type="text" name="nome" id="nome" value="{{ $v('nome') }}"></div>
    <div class="campo"><label for="guerra">Nome de guerra</label><input type="text" name="guerra" id="guerra" value="{{ $v('guerra') }}"></div>
  </div>
  <div class="linha">
    <div class="campo"><label for="cargo">Cargo</label><input type="text" name="cargo" id="cargo" value="{{ $v('cargo') }}"><p class="dica">Obrigatório para quem será autoridade instauradora.</p></div>
    <div class="campo"><label for="secao">Seção</label><input type="text" name="secao" id="secao" value="{{ $v('secao') }}"><p class="dica">Opcional. Entra no texto da portaria e no objeto.</p></div>
    <div class="campo"><label for="om_id">OM</label><select name="om_id" id="om_id"><option value="">—</option>@foreach($oms as $o)<option value="{{ $o->id }}" @selected((int) $v('om_id') === $o->id)>{{ $o->rotulo() }}</option>@endforeach</select></div>
  </div>
  <fieldset style="border:1px solid var(--linha);border-radius:10px;margin:0 0 14px"><legend style="font-weight:600">Designado como</legend>
    <label style="font-weight:400"><input type="checkbox" name="habs[]" value="aut" @checked(in_array('aut', $habs, true))> Autoridade instauradora</label>
    <label style="font-weight:400"><input type="checkbox" name="habs[]" value="sdt" @checked(in_array('sdt', $habs, true))> Sindicante</label>
    <p class="dica">Pode marcar os dois, ou nenhum (ex.: sindicado, testemunha).</p></fieldset>
  <div class="barra"><span class="grow"></span><a class="btn sec" href="{{ route('pessoas.index') }}">Cancelar</a><button class="btn" type="submit">Salvar</button></div>
</form>
@endsection
