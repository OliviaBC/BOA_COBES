@extends('layouts.app')

@section('title', 'Login Administrativo')

@section('content')
<!-- Hero Section -->
<div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 3rem; border-radius: 16px; margin-bottom: 2rem; text-align: center;">
    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 32px;">
        <i class="fas fa-user-shield"></i>
    </div>
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">Painel Administrativo</h1>
    <p style="font-size: 1.2rem; opacity: 0.9; max-width: 600px; margin: 0 auto;">
        Acesso restrito ao Portal de Boletins
    </p>
</div>

<!-- Login Form -->
<div style="max-width: 500px; margin: 0 auto;">
    <div class="form-container" style="background: var(--card-bg); border: 1px solid var(--border-color);">
        <h2 class="form-title" style="color: var(--text-primary); margin-bottom: 2rem;">
            <i class="fas fa-lock" style="color: #667eea; margin-right: 0.5rem;"></i>
            Acesso Administrativo
        </h2>

        <form method="POST" action="{{ route('admin.auth.login') }}">
            @csrf

            <!-- Exibir erros de validação -->
            @if ($errors->any())
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <h4 style="margin: 0 0 0.5rem 0; font-weight: 600;">
                        <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i>
                        Erro de Login
                    </h4>
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Exibir mensagem de sucesso -->
            @if (session('success'))
                <div style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="form-group">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope" style="color: #667eea; margin-right: 0.5rem;"></i>
                    E-mail
                </label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Digite seu e-mail administrativo" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">
                    <i class="fas fa-key" style="color: #667eea; margin-right: 0.5rem;"></i>
                    Senha
                </label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Digite sua senha" required>
            </div>

            <div style="background: var(--warning-bg); padding: 1rem; border-radius: 12px; margin: 1.5rem 0; border-left: 4px solid var(--warning-border);">
                <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-primary); font-size: 14px;">
                    <i class="fas fa-shield-alt"></i>
                    <span>Acesso restrito apenas para administradores autorizados</span>
                </div>
            </div>

            <div class="text-center mb-4">
                <button type="submit" class="btn btn-primary" style="padding: 14px 32px; font-size: 16px; width: 100%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <i class="fas fa-sign-in-alt"></i>
                    Acessar Painel
                </button>
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: 1.5rem; margin-top: 1.5rem;">
                <div class="text-center">
                    <a href="{{ route('login') }}" style="color: var(--text-secondary); text-decoration: none; margin: 10px 0; display: inline-block; font-weight: 500;">
                        <i class="fas fa-arrow-left"></i>
                        Voltar ao Login de Consignatárias
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Security Info Section -->
<div style="background: var(--input-bg); padding: 2rem; border-radius: 16px; margin-top: 2rem; text-align: center;">
    <h3 style="color: var(--text-primary); margin-bottom: 1rem; font-weight: 700;">
        <i class="fas fa-shield-alt" style="color: #667eea; margin-right: 0.5rem;"></i>
        Sistema Seguro
    </h3>
    <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 1.1rem;">
        O painel administrativo possui medidas de segurança avançadas para proteger os dados do sistema.
    </p>
    <div style="display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 0.5rem; color: #667eea;">
            <i class="fas fa-user-shield"></i>
            <span>Acesso Restrito</span>
        </div>
        <div style="display: flex; align-items: center; gap: 0.5rem; color: #10b981;">
            <i class="fas fa-lock"></i>
            <span>Criptografia SSL</span>
        </div>
        <div style="display: flex; align-items: center; gap: 0.5rem; color: #f59e0b;">
            <i class="fas fa-history"></i>
            <span>Log de Atividades</span>
        </div>
    </div>
</div>
@endsection