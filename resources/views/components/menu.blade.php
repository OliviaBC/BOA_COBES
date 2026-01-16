<div class="container-fluid mt-4 px-0">
    <div class="row m-0"> 
        
        <div class="col-auto ps-0"> 
            <div class="card border-0 shadow-sm" style="width: 280px; border-radius: 0 0.5rem 0.5rem 0;">
                <div class="card-body">
                    <form action="{{ route('ofertas.index') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Buscar por título ou descrição...">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>


                        <div class="col-12">
                            <label for="categoria" class="form-label fw-semibold small">Categoria</label>
                            <select id="categoria" name="categoria" class="form-select form-select-sm">
                                <option value="">Todas</option>
                                @foreach($categorias as $cat)
                                <option value="{{ $cat->id }}" @selected(request('categoria') == $cat->
                                    {{ $cat->nome }}
                                </option>
                            @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="status" class="form-label fw-semibold small">Status</label>
                            <select id="status" name="status" class="form-select form-select-sm">
                                <option value="">Todos</option>
                                <option value="pendente" @selected(request('status')==='pendente')>Pendente</option>
                                <option value="aprovada" @selected(request('status')==='aprovada')>Aprovada</option>
                            </select>
                        </div>

                        <div class="col-12 d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-gradient btn-sm">Filtrar</button>
                            <a href="{{ route('ofertas.index') }}" class="btn btn-light btn-sm text-muted">Limpar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-gradient {
        color: #fff;
        background: linear-gradient(90deg, #0d47a1 0%, #1a3fb3 50%, #0a2f78 100%);
        border: none;
        border-radius: .4rem;
        padding: .5rem 1rem;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-gradient:hover { filter: brightness(1.1); color: #fff; }
    
    .form-control-sm, .form-select-sm { font-size: 0.85rem; }
</style>