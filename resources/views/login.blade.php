
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="background: var(--bg-navbar); color: var(--text-navbar); padding: 3rem; border-radius: 16px; margin-bottom: 2rem; text-align: center;">
    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 32px;">
        <i class="fas fa-shield-alt"></i>
    </div>
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">Boletim de Ofertas da Administração</h1>
</div>

<div class="container d-flex justify-content-center align-items-center">
    <div class="card shadow-lg rounded-3 p-4" style="max-width: 450px; width: 100%;">

    
            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Formulário -->
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <!-- Login -->
            <div class="mb-3">
                <label for="login" class="form-label fw-semibold">Login</label>
                <div class="input-group has-validation">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" 
                        name="login" 
                        class="form-control @error('login') is-invalid @enderror" 
                        placeholder="Digite seu login"
                        value="{{ old('login') }}">
                </div>
                
              @error('login')
                <div class="alert alert-danger mt-2 py-2 small">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
            @enderror

            <!-- Senha -->
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Senha</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="Digite sua senha" required>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Botão -->
            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">
                <i class="fas fa-sign-in-alt me-1"></i> Entrar
            </button>
        </form>

        <!-- Link de cadastro -->
        <div style="border-top: 1px solid var(--border-color); padding-top: 1.5rem; margin-top: 1.5rem;">
                <div class="text-center">
                    <a href="{{ route('usuarios.create') }}" style="color: #3b82f6; text-decoration: none; margin: 10px 0; display: inline-block; font-weight: 500;">
                        <i class="fas fa-user-plus"></i>
                        Primeiro acesso? Faça seu cadastro
                    </a>
                    <br>
                    <a href="{{ route('password.request') }}" style="color: var(--text-secondary); text-decoration: none; margin-top: 10px; display: inline-block; font-weight: 500;">
                        <i class="fas fa-key"></i>
                        Esqueceu sua senha?
                    </a>
            
                </div>
            </div>
    </div>
</div>
@endsection


