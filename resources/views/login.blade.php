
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

        <!-- Formulário -->
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <!-- Login -->
            <div class="mb-3">
                <label for="login" class="form-label fw-semibold">Login</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" id="login" name="login" class="form-control @error('login') is-invalid @enderror"
                           placeholder="Digite seu e-mail institucional" value="{{ old('login') }}" required autofocus>
                </div>
                
                @if ($errors->has('login'))
                    <div class="alert alert-danger">
                        {{ $errors->first('login') }}
                    </div>
@endif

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
        <div class="text-center mt-4">
            <a href="{{ route('usuarios.create') }}" class="text-primary fw-semibold">
                <i class="fas fa-user-plus me-1"></i> Primeiro acesso? Faça seu cadastro
            </a>
        </div>
    </div>
</div>
@endsection
