@extends('layouts.app')

@section('content')
    <h1>Verifique seu e-mail</h1>

    <p>
        Antes de continuar, confirme seu e-mail clicando no link que enviamos.
    </p>

    @if (session('status') == 'verification-link-sent')
        <p>Um novo link foi enviado para seu e-mail.</p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Reenviar e-mail</button>
    </form>
@endsection
