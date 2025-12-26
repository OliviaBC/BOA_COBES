@extends('layouts.app')

@section('title', 'Cadastro de Usuários')

@section('content')
<div style="background: var(--bg-navbar); color: var(--text-navbar); padding: 3rem; border-radius: 16px; margin-bottom: 2rem; text-align: center;">
    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 32px;">
        <img src="public/images/logo/prefeitura-sp-logo.png ">
    </div>
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">Cadastro de Usuários</h1>
    <p style="font-size: 1.2rem; opacity: 0.9; max-width: 600px; margin: 0 auto;">
        Preencha os campos abaixo com os seus dados para acessar o sistema
    </p>
</div>


<div class="form-container" style="background: var(--card-bg); border: 1px solid var(--border-color); padding: 2rem; border-radius: 12px; max-width: 700px; margin: 2rem auto;">
    <h2 class="form-title" style="color: var(--text-primary); margin-bottom: 2rem;">
        <i class="fas fa-user-plus" style="color: #15359cff; margin-right: 0.5rem;"></i>
        Cadastro de Servidor
    </h2>

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        {{-- Exibir erros de validação --}}
        @if ($errors->any())
            <div style="background: #fef2f2; border: 1px solid #642626ff; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <h4 style="margin: 0 0 0.5rem 0; font-weight: 600;">
                    <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                    Erros de Validação
                </h4>
                <ul style="margin: 0; padding-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Mensagem de sucesso --}}
        @if (session('success'))
            <div style="background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Seção de dados --}}
        <div style="background: var(--info-bg); padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid var(--info-border);">
            <h3 style="color: var(--text-primary); margin-bottom: 1rem; font-weight: 600;">
                <i class="fas fa-id-card" style="margin-right: 0.5rem;"></i>
                Informações do Servidor
            </h3>
            <p style="color: var(--text-secondary); margin: 0; font-size: 14px;">
                Preencha os dados obrigatórios para criar seu acesso
            </p>
        </div>

        <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            {{-- Nome Completo --}}
            <div class="form-group">
                <label for="nome_completo" class="form-label">
                    <i class="fas fa-user" style="color: #15359cff; margin-right: 0.5rem;"></i>
                    Nome Completo *
                </label>
                <input type="text" id="nome_completo" name="nome_completo" class="form-control" placeholder="Digite seu nome completo" value="{{ old('nome_completo') }}" required>
            </div>

            {{-- E-mail Institucional --}}
            <div class="form-group">
                <label for="email_institucional" class="form-label">
                    <i class="fas fa-envelope" style="color: #15359cff; margin-right: 0.5rem;"></i>
                    E-mail Institucional *
                </label>
                <input type="email" id="email_institucional" name="email_institucional" class="form-control" placeholder="exemplo@prefeitura.sp.gov.br" value="{{ old('email_institucional') }}" required>
            </div>

            {{-- RF --}}
            <div class="form-group">
                <label for="rf" class="form-label">
                    <i class="fas fa-id-badge" style="color: #15359cff; margin-right: 0.5rem;"></i>
                    RF *
                </label>
                <input type="text" id="rf" name="rf" class="form-control" placeholder="Registro Funcional" value="{{ old('rf') }}" data-mask="000.000-0" required>
            </div>

            {{-- Secretaria --}}
            <div class="form-group">
                <label for="secretaria" class="form-label">
                    <i class="fas fa-building" style="color: #15359cff; margin-right: 0.5rem;"></i>
                    Secretaria *
                </label>
                <input type="text" id="secretaria" name="secretaria" class="form-control" placeholder="Ex.: Secretaria Municipal de Gestão" value="{{ old('secretaria') }}" required>
            </div>

            {{-- Unidade --}}
            <div class="form-group">
                <label for="unidade" class="form-label">
                    <i class="fas fa-sitemap" style="color: #15359cff; margin-right: 0.5rem;"></i>
                    Unidade *
                </label>
                <input type="text" id="unidade" name="unidade" class="form-control" placeholder="Ex.: Departamento de Compras" value="{{ old('unidade') }}" required>
            </div>

            {{-- Senha --}}
            <div class="form-group" style="grid-column: span 2;">
                <label for="password" class="form-label">
                    <i class="fas fa-lock" style="color: #15359cff; margin-right: 0.5rem;"></i>
                    Senha *
                </label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Digite sua senha" required>
            </div>
        </div>

        {{-- Botão --}}
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary w-100 fw-bold" style="padding: 1rem; font-size: 1.2rem;">
                <i class="fas fa-user-check me-1"></i> Enviar
            </button>
            <a href="{{ route('login') }}" class="btn btn-primary w-100 fw-bold" style="padding: 1rem; font-size: 1.2rem; margin-top: 10px">
                <i class="fas fa-user-check me-1"></i> Login
            </a>
        </div>
</div>
