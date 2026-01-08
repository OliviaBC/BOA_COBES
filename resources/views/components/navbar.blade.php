<nav class="navbar navbar-expand-lg shadow-sm border-1 bg-white">
    <div class="container align-items-end justify-content-between">
        <span class="navbar-brand">
            <img src="{{ asset('images/logo_PrefSP_com fundo_horizontal_fundo claro.png') }}" width="160px;" />

            <span class="align-bottom ms-3">
                {{ config('app.sigla') }}
            </span>
        </span>

        <div class="dropdown w-100 text-end">
            <span class="fs-5">Olá, </span>
            <a href="#" class="fs-5 text-primary text-decoration-none dropdown-toggle" role="button"
                data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                {{ explode(' ', auth()->user()->name)[0] }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end pt-0" style="min-width: 250px;">
                <li class="dropdown-item-text text-bg-primary py-3">
                    <strong style="white-space: nowrap;">{{ auth()->user()->name ?? 'Guest User' }}</strong>
                    <p class="m-0 p-0 small" style="white-space: nowrap;"><i class="fa-solid fa-at me-1"></i> {{ auth()->user()->email_institucional ?? '' }}</p>
                    <p class="m-0 p-0 small text-uppercase" style="white-space: nowrap;"><i class="fa-solid fa-user me-1"></i> {{ auth()->user()->perfil->perfil ?? '' }}</p>
                    <p class="m-0 p-0 small text-uppercase" style="white-space: nowrap;"><i class="fa-solid fa-building me-1"></i> {{ auth()->user()->orgao->orgao ?? '' }}</p>
                </li>
                @can('change-password')
                    <li><a class="dropdown-item text-primary py-2" href="{{ route('showChangePassword') }}"><i class="fa-solid fa-lock me-2"></i> Alterar minha senha</a></li>
                @endcan
                <li><a class="dropdown-item text-danger py-2" href="{{ route('logout') }}"><i class="fa-solid fa-right-from-bracket me-2"></i> Sair do sistema</a></li>
            </ul>
        </div>
    </div>
</nav>

<nav class="navbar navbar-expand-lg bg-primary navbar-dark">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav">
               
            </div>
        </div>
    </div>
</nav>
