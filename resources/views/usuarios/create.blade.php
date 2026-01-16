@extends('layouts.app')

@section('title', 'Cadastro de Usuários')

@section('content')
<div class="page-wrapper" style="padding-bottom: 5rem;">
    {{-- CABEÇALHO AZUL (BANNER) --}}
    <div style="background: var(--bg-navbar); color: var(--text-navbar); padding: 3rem; border-radius: 16px; margin-bottom: 2rem; text-align: center;">
    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 32px;">
        <i class="fas fa-shield-alt"></i>
    </div>
    <h1 style="font-size: 2.8rem; font-weight: 700; margin-bottom: 0.5rem; letter-spacing: -1px;">Cadastro de Usuários</h1>
        <p style="font-size: 1.1rem; opacity: 0.9; max-width: 600px; margin: 0 auto;">
            Preencha os campos abaixo com os seus dados para acessar o sistema
        </p>
</div>

    <div class="form-container" style="background: white; border: 1px solid #e2e8f0; padding: 2.5rem; border-radius: 16px; max-width: 800px; margin: 0 auto; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
        
        <h2 class="form-title" style="var(--text-primary); margin-bottom: 2rem; display: flex; align-items: center; gap: 0.75rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 1rem;">
            <i class="fas fa-user-plus" style="color: #15359cff;"></i>
            Cadastro de Servidor
        </h2>

        <form method="POST" action="{{ route('usuarios.store') }}">
            @csrf

            {{-- Alertas de Erro/Sucesso --}}
            @if ($errors->any())
                <div style="background: #fef2f2; border: 1px solid #fee2e2; color: #dc2626; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div style="background: #ecfdf5; border: 1px solid #d1fae5; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Card Interno: Informações do Servidor --}}
            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 5px solid #15359cff;">
                <h3 style="color: #1e293b; margin-bottom: 0.5rem; font-size: 1.1rem; font-weight: 600;">
                    <i class="fas fa-id-card" style="margin-right: 0.5rem; color: #15359cff;"></i>
                    Informações do Servidor
                </h3>
                <p style="color: #64748b; margin: 0; font-size: 0.9rem;">Preencha os dados obrigatórios para criar seu acesso</p>
            </div>

            {{-- Grid de Campos --}}
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group" style="grid-column: span 2;">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155;">Nome Completo *</label>
                    <input type="text" name="nome_completo" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="Digite seu nome completo" value="{{ old('nome_completo') }}" required>
                </div>

                <div class="form-group">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155;">E-mail Institucional *</label>
                    <input type="email" name="email_institucional" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="exemplo@prefeitura.sp.gov.br" value="{{ old('email_institucional') }}" required>
                </div>

                <div class="form-group">
                <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155;">RF *</label>
                {{-- ADICIONADO: id="rf" --}}
                <input type="text" id="rf" name="rf" class="form-control" 
                    style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" 
                    placeholder="000.000.0" value="{{ old('rf') }}" required>
                
                <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-masker/1.2.0/vanilla-masker.min.js"></script>
                <script>
                    VMasker(document.querySelector("#rf")).maskPattern("999.999.9");
                </script>
            </div>

                <div class="form-group">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155;">Secretaria *</label>
                    <input type="text" name="secretaria" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="Ex.: Secretaria Municipal de Gestão" value="{{ old('secretaria') }}" required>
                </div>

                <div class="form-group">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155;">Unidade *</label>
                    <input type="text" name="unidade" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="Ex.: COBES" value="{{ old('unidade') }}" required>
                </div>

                <div class="form-group">
                    <label style="display: block; font-weight: 600; margin-bottom: 0.5rem; color: #334155;">Login *</label>
                    <input type="email" name="login" class="form-control" style="width: 208%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px;" placeholder="email@login" value="{{ old('login') }}" required>
                </div>

            </div>
       
                <!-- Botões -->
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="padding: 14px 32px; font-size: 16px;">
                        <i class="fas fa-paper-plane"></i>
                        Enviar Cadastro

                     @if(session('success'))
                        <div style="background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                        </div>
                    @endif
                    </button>
                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 14px 32px; font-size: 16px;">
                        <i class="fas fa-user"></i>
                        Login
        </a>
                    <button type="reset" class="btn btn-secondary" style="padding: 14px 32px; font-size: 16px;">
                        <i class="fas fa-undo"></i>
                        Limpar Formulário
                    </button>

            </div>
        </form>
    </div>
</div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-masker/1.2.0/vanilla-masker.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // 1. Máscara do RF (Sempre ativa)
        const rfElement = document.querySelector("#rf");
        if (rfElement) {
            VMasker(rfElement).maskPattern("999.999.9");
        }

        // 2. Pop-up de Sucesso (Dispara se houver a sessão success)
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: "{!! session('success') !!}",
                confirmButtonColor: '#002255',
                confirmButtonText: 'Ir para o Login'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('login') }}";
                }
            });
        @endif

        // 3. Pop-up de Erros (Dispara se houver qualquer erro de validação)
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Atenção!',
                html: `<div style="text-align: left;">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                       </div>`,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Corrigir'
            });
        @endif
    });
</script>