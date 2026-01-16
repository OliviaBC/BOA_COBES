
@extends('layouts.app')

@section('title', 'Página Inicial')

@section('content')
<div class="container py-4">
    <div class="row">
        {{-- Sidebar com o filtro (arquivo separado) --}}
        <aside class="col-12 col-md-3 mb-4 mb-md-0">
            @include('components.menu') {{-- chama o arquivo separado --}}
        </aside>

        {{-- Conteúdo principal da Home --}}
        <main class="col-12 col-md-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    @php
                        $primeiroNome = explode(' ', auth()->user()->nome_completo)[0];
                    @endphp
                    <h1 class="h3 mb-3">Bem-vinda(o), {{ $primeiroNome }}!</h1>
                    <p class="text-muted mb-4">
                        Utilize o menu lateral para realizar uma busca ou navegar pelo sistema.
                        Você também pode acessar a listagem completa e cadastrar ofertas nas opções abaixo.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-6 col-lg-4">
                            <a href="{{ route('ofertas.index') }}" class="text-decoration-none">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title mb-2">Ofertas</h5>
                                        <p class="card-text text-muted">Ver todas as ofertas disponíveis.</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6 col-lg-4">
                            <a href="{{ route('ofertas.create') }}" class="text-decoration-none">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h5 class="card-title mb-2">Cadastrar Oferta</h5>
                                        <p class="card-text text-muted">Criar uma nova oferta.</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
