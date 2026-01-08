<nav class="navbar navbar-expand-lg shadow-sm border-1 bg-white">
    <div class="container align-items-end justify-content-between">
        <span class="navbar-brand">
            <img src="{{ asset('images/logo_PrefSP_com fundo_horizontal_fundo claro.png') }}" width="160px;" />

            <span class="align-bottom ms-3">
                {{ config('app.sigla') }}
            </span>
        </span>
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
                <a href="{{ route('quem-somos') }}"
                    class="nav-link text-center @if ($currentRouteName == 'quem-somos') active @endif"><i
                        class="fa-solid fa-info"></i><br />Quem Somos</a>
                <a href="{{ route('login') }}"
                    class="nav-link text-center @if ($currentRouteName == 'showLogin') active @endif"><i
                        class="fa-solid fa-right-to-bracket"></i><br />Login</a>
                <a href="{{ route('showRegister') }}"
                    class="nav-link text-center @if ($currentRouteName == 'showRegister') active @endif"><i
                        class="fa-solid fa-user-plus"></i><br />Cadastrar</a>
            </div>
        </div>
    </div>
</nav>
