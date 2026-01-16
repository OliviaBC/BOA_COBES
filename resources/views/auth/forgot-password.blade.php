@extends('layouts.app')

@section('title', 'Esqueceu sua Senha')

@section('content')
<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div style="max-width: 500px; width: 100%;">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="width: 80px; height: 80px; background: var(--bg-navbar); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 32px; color: var(--text-navbar);">
                <i class="fas fa-key"></i>
            </div>
            <h1 style="font-size: 2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">
                Esqueceu sua Senha?
            </h1>
            <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.6;">
                Digite seu e-mail cadastrado e enviaremos um link para redefinir sua senha.
            </p>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div style="background: #d1fae5; border: 1px solid #10b981; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: #fee2e2; border: 1px solid #ef4444; color: #991b1b; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                <i class="fas fa-exclamation-circle" style="margin-right: 0.5rem;"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Form -->
        <div style="background: var(--card-bg); border: 1px solid var(--border-color); border-radius: 12px; padding: 2rem;">
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div style="margin-bottom: 1.5rem;">
                    <label for="email" class="form-label" style="color: var(--text-primary); font-weight: 600; margin-bottom: 0.5rem; display: block;">
                        <i class="fas fa-envelope" style="color: #3b82f6; margin-right: 0.5rem;"></i>
                        E-mail Cadastrado
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email_institucional" 
                           class="form-control" 
                           placeholder="seuemail@prefeitura.sp.gov.br" 
                           value="{{ request()->query('email') }}" {{-- Isso pesca o e-mail da URL do log --}}
                           required
                           style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; background: var(--input-bg); color: var(--text-primary); font-size: 16px;">
                    
                    @error('email_institucional')
                        <div style="color: #ef4444; font-size: 14px; margin-top: 0.5rem;">
                            <i class="fas fa-exclamation-circle" style="margin-right: 0.25rem;"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" 
                        class="btn btn-primary" 
                        style="width: 100%; padding: 14px; font-size: 16px; font-weight: 600; background: var(--bg-navbar); color: white; border: none; border-radius: 8px; cursor: pointer; transition: background-color 0.2s;">
                    <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i>
                    Enviar Link de Redefinição
                </button>
            </form>
        </div>

        <!-- Help Section -->
        <div style="text-align: center; margin-top: 2rem;">
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">
                Lembrou sua senha?
            </p>
            <a href="{{ route('login') }}" 
               style="color: var(--primary-color); text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-arrow-left"></i>
                Voltar para o Login
            </a>
        </div>

    </div>
</div>

<style>
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    @media (max-width: 768px) {
        div[style*="max-width: 500px"] {
            max-width: 100% !important;
            padding: 1rem;
        }
    }
</style>
@endsection
