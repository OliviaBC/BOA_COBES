<div class="card border-0 shadow-sm" style="min-width: 200px;">
    <div class="card-body">

        {{-- Título da seção opcional --}}
        {{-- <h6 class="mb-3">Filtros</h6> --}}

        <form method="GET" action="{{ route('ofertas.index') }}" class="row g-3">

            {{-- Busca --}}
            <div class="col-12">
                <label for="q" class="form-label fw-semibold">Busca</label>
                <input
                    type="text"
                    class="form-control"
                    id="q"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Digite palavras-chave..."
                >
            </div>

            {{-- Categoria --}}
            <div class="col-12">
                <label for="categoria" class="form-label fw-semibold">Categoria</label>
                <select id="categoria" name="categoria" class="form-select">
                    <option value="">Todas</option>
                    @isset($categorias)
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" @selected(request('categoria') == $cat->id)>
                                {{ $cat->nome }}
                            </option>
                        @endforeach
                    @endisset
                </select>
            </div>

            {{-- Status --}}
            <div class="col-12">
                <label for="status" class="form-label fw-semibold">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Todos</option>
                    <option value="pendente" @selected(request('status')==='pendente')>Pendente</option>
                    <option value="aprovada" @selected(request('status')==='aprovada')>Aprovada</option>
                    {{-- adicione mais se houver --}}
                </select>
            </div>

            {{-- Botões --}}
            <div class="col-12 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-gradient">
                    Filtrar
                </button>

                <a href="{{ route('ofertas.index') }}" class="btn btn-secondary">
                    Limpar
                </a>
            </div>
        </form>
    </div>
</div>

    {{-- Estilo opcional para o botão em gradiente azul (similar ao da imagem) --}}
    <style>
    /* escopo local: se preferir, mova para seu CSS global */
    .btn-gradient {
        color: #fff;
        background: linear-gradient(90deg, #0d47a1 0%, #1a3fb3 50%, #0a2f78 100%);
        border: none;
        border-radius: .6rem;
        padding: .6rem 1rem;
        font-weight: 600;
    }
    .btn-gradient:hover {
        filter: brightness(1.05);
        color: #fff;
    }
    </style>
