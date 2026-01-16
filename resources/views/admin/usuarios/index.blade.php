@extends('layouts.app')


<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Gestão de Usuários</h5>
        <form action="{{ route('admin.usuarios.index') }}" method="GET" class="d-flex gap-2">
            <select name="secretaria" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todas as Secretarias</option>
                <option value="SEGES">SEGES</option>
                <option value="SME">SME</option>
            </select>
        </form>
    </div>

    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>Secretaria</th>
                <th>Unidade</th>
                <th>Nome</th>
                <th>Perfil</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $user)
            <tr>
                <td>{{ $user->secretaria }}</td>
                <td>{{ $user->unidade }}</td>
                <td>{{ $user->nome_completo }}</td>
                <td>
                    <span class="badge {{ $user->perfil == 'admin' ? 'bg-danger' : 'bg-primary' }}">
                        {{ strtoupper($user->perfil) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.usuarios.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                    <form action="{{ route('admin.usuarios.destroy', $user->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir usuário?')">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>