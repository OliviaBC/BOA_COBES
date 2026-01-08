@extends('layouts.app')
@section('content')
<h2>Ofertas em Aprovação</h2>
<table class=\"table table-striped\">
<thead><tr><th>Secretaria</th><th>Unidade</th><th>Categoria</th><th>Nome</th><th>Quantidade</th><th>Ações</th></tr></thead>
<tbody>
@foreach($ofertas as $o)
<tr>
  <td>{{ $o->secretaria->nome }}</td>
  <td>{{ $o->unidade->nome }}</td>
  <td>{{ $o->categoria->nome }}</td>
  <td>{{ $o->nome }}</td>
  <td>{{ $o->qtde_ofertada }}</td>
  <td>
    <form method=\"POST\" action=\"{{ route('admin.ofertas.aprovadas',$o) }}\" class=\"d-inline\">@csrf<input type=\"hidden\" name=\"action\" value=\"approve\"><button class=\"btn btn-success btn-sm\">Aprovar</button></form>
    <form method=\"POST\" action=\"{{ route('admin.ofertas.aprovadas',$o) }}\" class=\"d-inline\">@csrf<input type=\"hidden\" name=\"action\" value=\"reject\"><button class=\"btn btn-danger btn-sm\">Recusar</button></form>
  </td>
</tr>
@endforeach
</tbody>
</table>
{{ $ofertas->links() }}
@endsection
