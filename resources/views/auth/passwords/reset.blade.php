@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Redefinir Senha</h2>

    @if($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="email" name="email" placeholder="seu.email@prefeitura.sp.gov.br" required>
        <input type="password" name="password" placeholder="Nova senha" required>
        <input type="password" name="password_confirmation" placeholder="Confirmar nova senha" required>
        <button type="submit">Redefinir</button>
    </form>

    <p style="margin-top: 10px;">
        <a href="{{ route('login') }}">Voltar ao login</a>
    </p>
</div>


@endsection
