@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $oferta->nome }}</h1>
    <img src="{{ asset('storage/' . $oferta->foto) }}" alt="{{ $oferta->nome }}" style="max-width:300px;">
    <p>Quantidade: {{ $oferta->quantidade }}</p>
    <p>Expira em: {{ \Carbon\Carbon::parse($oferta->expira_em)->format('d/m/Y') }}</p>
    <p>Unidade: {{ $oferta->unidade }}</p>
    <div class="modal-dialog modal-dialog-centered">
        <button class="btn btn-success">Tenho Interesse</button>
    </div>
</div>
