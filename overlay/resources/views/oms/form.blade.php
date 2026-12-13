@extends('layouts.app')
@section('titulo', $o->exists ? 'Editar OM' : 'Nova OM')
@section('conteudo')
@php $v = fn($k, $d = '') => old($k, $o->$k ?? $d); @endphp
<h1>{{ $o->exists ? 'Editar OM' : 'Nova OM' }}</h1>
<form method="post" action="{{ $o->exists ? route('oms.update', $o) : route('oms.store') }}" class="card">
  @csrf @if($o->exists) @method('PUT') @endif
  <div class="linha">
    <div class="campo"><label for="sigla">Sigla *</label><input type="text" name="sigla" id="sigla" value="{{ $v('sigla') }}"></div>
    <div class="campo"><label for="nome">Nome</label><input type="text" name="nome" id="nome" value="{{ $v('nome') }}"></div>
    <div class="campo"><label for="cidade">Cidade *</label><input type="text" name="cidade" id="cidade" value="{{ $v('cidade') }}"></div>
    <div class="campo"><label for="uf">UF</label><input type="text" name="uf" id="uf" value="{{ $v('uf') }}" maxlength="2"></div>
  </div>
  <div class="campo"><label for="cabecalho">Cabeçalho dos documentos (uma linha por linha)</label><textarea name="cabecalho" id="cabecalho" rows="5" placeholder="MINISTÉRIO DA DEFESA&#10;EXÉRCITO BRASILEIRO&#10;NOME DA OM">{{ $v('cabecalho') }}</textarea></div>
  <div class="barra"><span class="grow"></span><a class="btn sec" href="{{ route('oms.index') }}">Cancelar</a><button class="btn" type="submit">Salvar</button></div>
</form>
@endsection
