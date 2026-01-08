@extends('layouts.app')
@section('content')
<h2>Gestão de Usuários</h2>
<table class=\"table table-striped\">
<thead><tr><th>Secretaria</th><th>Unidade</th><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Ações</th></tr></thead>
<tbody>
@foreach($users as $u)
<tr>
  <td>{{ optional($u->secretaria)->nome }}</td>
  <td>{{ optional($u->unidade)->nome }}</td>
  <td>{{ $u->name }}</td>
  <td>{{ $u->email }}</td>
  <td>{{ implode(',',$u->getRoleNames()->toArray()) }}</td>
  <td>
    <form method=\"POST\" action=\"{{ route('admin.users.update',$u) }}\">@csrf
      <select name=\"role\" class=\"form-control form-control-sm\" style=\"width:140px;display:inline-block\">
        <option value=\"user\">Usuário</option>
        <option value=\"admin\">Administrador</option>
      </select>
      <button class=\"btn btn-primary btn-sm\">Salvar</button>
    </form>
    <form method=\"POST\" action=\"{{ route('admin.users.destroy',$u) }}\" class=\"d-inline\">@csrf @method('DELETE')<button class=\"btn btn-danger btn-sm\">Excluir</button></form>
  </td>
</tr>
@endforeach
</tbody>
</table>
{{ $users->links() }}
@endsection
