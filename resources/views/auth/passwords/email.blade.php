@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Recuperar Senha</h2>
    <p>Informe seu e-mail institucional para receber o link de redefinição.</p>

    @if(session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    @error('email')
        <div class="alert error">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <input type="email" name="email" placeholder="seu.email@prefeitura.sp.gov.br" required autofocus>
        <button type="submit" class="btn btn-primary">Enviar link</button>
    </form>

    <p style="margin-top: 10px;">
        <a href="{{ route('login') }}" class="btn btn-primary">Voltar ao login</a>
    </p>
</div>

@endsection
