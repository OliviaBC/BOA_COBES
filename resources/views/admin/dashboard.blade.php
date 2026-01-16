@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-3 px-md-5">
    {{-- Banner de Boas-vindas (Fiel à foto 2dcba6) --}}
    <div class="rounded-4 p-4 mb-4 text-white shadow-sm" 
         style="background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);">
        <div class="d-flex align-items-center">
            <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                <i class="fas fa-chart-pie fa-2x"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0">Dashboard Administrativo</h2>
                <p class="mb-0 opacity-75">Bem-vindo(a), Administrador. Gerencie usuários e ofertas do sistema.</p>
            </div>
        </div>
    </div>

    {{-- Cards de Indicadores --}}
    <div class="row g-4 mb-5">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">GESTÃO DE USUÁRIOS</p>
                        <h3 class="fw-bold mb-0">{{ $totalUsuarios }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                        <i class="fas fa-users fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        {{-- Card Pendentes (Em Aprovação) --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-warning border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">OFERTAS PENDENTES</p>
                        <h3 class="fw-bold mb-0 text-warning">{{ $ofertasPendentes }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        {{-- Repetir para Ofertas Publicadas e Expiradas --}}
    </div>

    {{-- Ações Rápidas (Seção inferior da foto 2dde51) --}}
    <h5 class="fw-bold mb-4"><i class="fas fa-bolt text-warning me-2"></i>Ações Rápidas</h5>
    <div class="row g-3">
        <div class="col-md-3">
            <a href="{{ route('admin.usuarios.index') }}" class="card border-0 shadow-sm p-3 text-decoration-none hover-shadow">
                <div class="d-flex align-items-center text-dark">
                    <i class="fas fa-user-shield text-primary me-3 fa-lg"></i>
                    <span>Gerenciar Usuários</span>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.ofertas.aprovacao') }}" class="btn btn-primary">
                Analisar Ofertas
            </a>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover { transform: translateY(-3px); transition: 0.3s; box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
</style>
@endsection

<!--<div class="row g-4">
    {{-- Card Total de Usuários (Azul) --}}
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted fw-bold small mb-1">TOTAL USUÁRIOS</p>
                    <h2 class="fw-bold mb-0">{{ $totalUsuarios }}</h2>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                    <i class="fas fa-users fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Pendentes (Vermelho) conforme foto 2dcba6 --}}
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 rounded-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted fw-bold small mb-1">PENDENTES</p>
                    <h2 class="fw-bold mb-0">{{ $ofertasPendentes }}</h2>
                </div>
                <div class="bg-danger bg-opacity-10 p-3 rounded-circle text-danger">
                    <i class="fas fa-clock fa-lg"></i>
                </div>
            </div>
        </div>
    </div>
</div>-->