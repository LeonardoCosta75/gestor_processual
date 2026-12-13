@extends('layouts.app')
@section('titulo', 'Partes no processo')
@section('conteudo')
<div class="barra"><h1 class="grow">Partes no processo</h1><a class="btn" href="{{ route('pessoas.create') }}">+ Nova pessoa</a></div>
@if($lista->isEmpty())
  <div class="card">Nenhuma pessoa cadastrada.</div>
@else
<table>
  <thead><tr><th>Posto</th><th>Nome</th><th>Guerra</th><th>Cargo</th><th>Seção</th><th>OM</th><th>Designado como</th><th></th></tr></thead>
  <tbody>
  @foreach($lista as $p)
    <tr>
      <td>{{ $p->tipo === 'civil' ? 'Civil' : $p->posto }}</td><td>{{ $p->nome }}</td><td>{{ $p->guerra }}</td><td>{{ $p->cargo }}</td><td>{{ $p->secao }}</td><td>{{ $p->om?->sigla }}</td>
      <td>@if($p->tem('aut'))<span class="chip">Autoridade instauradora</span> @endif @if($p->tem('sdt'))<span class="chip">Sindicante</span>@endif</td>
      <td style="white-space:nowrap">
        <a class="btn sec mini" href="{{ route('pessoas.edit', $p) }}">Editar</a>
        <form method="post" action="{{ route('pessoas.destroy', $p) }}" style="display:inline" onsubmit="return confirm('Excluir esta pessoa?')">@csrf @method('DELETE')<button class="btn perigo mini" type="submit">Excluir</button></form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
@endif
@endsection
