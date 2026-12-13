@extends('layouts.app')
@section('titulo', 'Processos')
@section('conteudo')
<div class="barra"><h1 class="grow">Processos</h1><a class="btn" href="{{ route('sindicancias.create') }}">+ Nova portaria</a></div>
@if($lista->isEmpty())
  <div class="card">Nenhuma portaria ainda. Cadastre a OM e as pessoas e use <b>Nova portaria</b>.</div>
@else
<table>
  <thead><tr><th>Tipo</th><th>Data</th><th>Portaria</th><th>NUP</th><th>Sindicante</th><th>Assunto</th></tr></thead>
  <tbody>
  @foreach($lista as $s)
    <tr class="lnk" onclick="location='{{ route('sindicancias.show', $s) }}'">
      <td><span class="chip">{{ $s->ptipo }}</span></td>
      <td>{{ \App\Support\Datas::br($s->data) }}</td>
      <td><a href="{{ route('sindicancias.show', $s) }}">{{ $s->numeroCompleto() }}</a></td>
      <td>{{ $s->nup }}</td>
      <td>{{ $s->sdt?->rotulo() }}</td>
      <td>{{ $s->assunto }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
@endif
@endsection
