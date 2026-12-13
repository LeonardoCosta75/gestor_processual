@extends('layouts.app')
@section('titulo', 'OMs')
@section('conteudo')
<div class="barra"><h1 class="grow">Organizações Militares</h1><a class="btn" href="{{ route('oms.create') }}">+ Nova OM</a></div>
@if($lista->isEmpty())
  <div class="card">Nenhuma OM cadastrada.</div>
@else
<table>
  <thead><tr><th>Sigla</th><th>Nome</th><th>Cidade</th><th></th></tr></thead>
  <tbody>
  @foreach($lista as $o)
    <tr><td>{{ $o->sigla }}</td><td>{{ $o->nome }}</td><td>{{ $o->cidade }}{{ $o->uf ? ', ' . $o->uf : '' }}</td>
      <td style="white-space:nowrap"><a class="btn sec mini" href="{{ route('oms.edit', $o) }}">Editar</a>
        <form method="post" action="{{ route('oms.destroy', $o) }}" style="display:inline" onsubmit="return confirm('Excluir esta OM?')">@csrf @method('DELETE')<button class="btn perigo mini" type="submit">Excluir</button></form></td></tr>
  @endforeach
  </tbody>
</table>
@endif
@endsection
