@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h4 class="text-center mb-4" style="color: #002766; font-weight: bold;">Definir Senha</h4>
                    
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group mb-3">
                        <label class="form-label text-muted small">E-mail Institucional</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-envelope text-muted"></i></span>
                            <input type="email" name="email_institucional" value="{{ request()->query('email') }}" class="form-control bg-light" readonly>
                        </div>
                    </div>

                        <div class="form-group mb-3">
                            <label class="form-label small">Nova Senha</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control border-start-0" placeholder="Digite sua nova senha" required autofocus>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label small">Confirme a Senha</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-check-circle text-muted"></i></span>
                                <input type="password" name="password_confirmation" class="form-control border-start-0" placeholder="Repita a senha" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg py-2" style="background-color: #002766; border: none;">
                                <i class="fas fa-save me-2"></i> Atualizar Senha
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="text-center mt-4">
                <small class="text-muted">Portal BOA - Prefeitura de São Paulo</small>
            </div>
        </div>
    </div>
</div>
@endsection