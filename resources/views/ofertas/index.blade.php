<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>


@extends('layouts.app')

@section('title', 'Ofertas')

@section('content')
<div class="container-fluid p-0 py-4">
    <div class="row">
        {{-- Menu lateral --}}
        <aside class="col-12 col-md-3 mb-4 mb-md-0">
            @include('components.menu')
        </aside>

        {{-- Conteúdo principal --}}
        <main class="col-12 col-md-9">
            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('ofertas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Cadastrar Oferta
                </a>
            </div>

            <div class="row w-100">
                @forelse ($ofertas as $oferta)
                    <div class="col-sm-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm">
                            @php 
                                $fotos = json_decode($oferta->fotos_paths) ?? []; 
                            @endphp

                            @if(count($fotos) > 0)
                                <img src="{{ Storage::url($fotos[0]) }}" class="card-img-top" style="height: 230px; object-fit: cover;" alt="{{ $oferta->nome }}">
                            @else
                                <img src="{{ asset('images/sem-imagem.png') }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Sem imagem">
                            @endif

                            <div class="card-body d-flex flex-column fs-5">
                                <h5 class="card-title text-primary fs-4">{{ $oferta->nome }}</h5>
                                <p class="mb-1"><strong>Quantidade:</strong> {{ $oferta->qtde_ofertada }}</p>
                                <p class="mb-2"><strong>Unidade:</strong> {{ $oferta->unidade->nome ?? '—' }}</p>

                                <div class="mb-3">
                                    @php                                
                                    $dataOferta = \Carbon\Carbon::parse($oferta->data_oferta);
                                    $estaExpirada = $dataOferta->isPast() && !$dataOferta->isToday();
                                @endphp

                                <p class="mb-1">
                                    <strong>Válido até:</strong> 
                                    <span class="{{ $estaExpirada ? 'text-danger' : '' }}">
                                        {{ $dataOferta->format('d/m/Y') }}
                                    </span>
                                </p>

                              {{-- Lógica do Status --}}
                              <div class="mb-3">
                                  @if($estaExpirada)
                                      <span class="badge bg-danger">Status: Expirado</span>
                                  @elseif($oferta->status === 'disponivel')
                                      <span class="badge bg-success">Status: Disponível</span>
                                  @elseif($oferta->status === 'em_analise')
                                      <span class="badge bg-warning text-dark">Status: Em análise</span>
                                  @elseif($oferta->status === 'esgotado')
                                      <span class="badge bg-dark">Status: Esgotado</span>
                                  @else
                                      <span class="badge bg-secondary">Status: {{ ucfirst($oferta->status) }}</span>
                                  @endif
                              </div>
</div>

                                <button type="button" 
                                        class="btn btn-primary btn-sm mt-auto w-50" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detalheOfertaModal" 
                                        data-oferta-id="{{ $oferta->id }}">
                                    Detalhes
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                 @if($ofertas->isEmpty())
                    <div class="col-12 w-100">
                    <div class="alert alert-info border-0 shadow-sm py-5 text-center" 
                        style="background-color: #e0f7fa; color: #006064;">
                        <i class="fa-solid fa-circle-info fa-2x mb-3 d-block"></i>
                        <span class="fs-5">Nenhuma oferta encontrada no momento.</span>
                        <p class="mb-0 mt-2">Tente ajustar seus filtros ou volte mais tarde.</p>
                    </div>
                </div>
        
            @endif
            @endforelse
                    </div>

            <div class="row">
                @foreach($ofertas as $oferta)
                    @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $ofertas->links() }}
            </div>
        </main>
    </div>
</div>

{{-- Modal Único --}}
<div class="modal fade" id="detalheOfertaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white" style ="background: var(--bg-navbar);">
                <h5 class="modal-title">Detalhes da Oferta</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalheOfertaConteudo">
                <div class="text-center p-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2">Carregando informações...</p>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <div id="statusBadgeContainer"></div>
                <div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-success" id="btnAbrirConfirmacao" data-id="">
                        Tenho Interesse
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalConfirmarInteresse" tabindex="-1" aria-hidden="true" style="z-index: 1060;" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <form id="formInteresse" action="" method="POST" class="modal-content text-dark">
            @csrf
            <div class="modal-header text-white" style="background: var(--bg-navbar);">
                <h5 class="modal-title">Registrar Interesse no Bem</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Responsável</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->nome_completo ?? 'Não identificado' }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">RF</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->rf ?? '—' }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold text-danger">Quantidade Desejada</label>
                        <input type="number" name="quantidade" id="inputQtdeDesejada" class="form-control border-danger" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Secretaria</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->secretaria ?? 'Secretaria não vinculada' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Unidade</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->unidade?? 'Unidade não vinculada' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">E-mail</label>
                        <input type="email" class="form-control bg-light" value="{{ auth()->user()->email_institucional ?? '' }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Telefone</label>
                        <input type="text" name="telefone" class="form-control" value="{{ auth()->user()->telefone ?? '' }}" required>
                    </div>
                </div>

                {{-- Seção de Recibos - Visível apenas após o registro (opcional) --}}
                <div id="botoesAcaoPosRegistro" class="mt-4 d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-outline-primary btn-sm">📄 Recibo de Retirada (SEI)</button>
                    <button type="button" class="btn btn-outline-danger btn-sm">📄 Recibo de Cancelamento</button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Confirmar Interesse</button>
                @push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Pop-up de Sucesso
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#0d47a1',
                timer: 3000
            });
        @endif

        // Pop-up de Erro (Geral)
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Ops...',
                text: "{{ session('error') }}",
                confirmButtonColor: '#d33'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Atenção',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#0d47a1',
            });
        @endif
    });
</script>
@endpush
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('detalheOfertaModal');
    const modalConfirmar = document.getElementById('modalConfirmarInteresse');

    // AJUSTE 1: Mova o listener do 'hidden.bs.modal' para fora do fetch.
    if (modalConfirmar) {
        modalConfirmar.addEventListener('hidden.bs.modal', function () {
            // Remove o fundo escuro travado
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(b => b.remove());

            // Destrava a rolagem e cliques da página
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';

            const instance = bootstrap.Modal.getInstance(modalConfirmar);
            if (instance) {
                instance.dispose();
            }
        });
    }

    if (modalElement) {
        modalElement.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-oferta-id');
            const conteudo = document.getElementById('detalheOfertaConteudo');
            const statusContainer = document.getElementById('statusBadgeContainer');

            conteudo.innerHTML = '<div class="text-center p-5"><div class="spinner-border "></div></div>';
            statusContainer.innerHTML = '';

            fetch(`/ofertas/${id}`, { headers: { 'Accept': 'application/json' } })
                .then(response => response.json())
                .then(data => {
                    // AJUSTE 3: Configuração do botão "Tenho Interesse"
                   const secretariaNome = data.secretaria?.nome ?? 'Não informada';
                    const unidadeNome = data.unidade?.nome ?? '—';

                    // Atualização do HTML de Detalhes
                    conteudo.innerHTML = `
                        <p class="mb-1 fs-5"><strong>Secretaria:</strong> ${secretariaNome}</p>
                        <p class="mb-1 fs-5"><strong>Unidade Ofertante:</strong> ${unidadeNome}</p>
                    `;

                    const btnTenhoInteresse = document.querySelector('#detalheOfertaModal .btn-success');
                    btnTenhoInteresse.onclick = function() {
                        const modalDetalhe = bootstrap.Modal.getInstance(modalElement);
                        if (modalDetalhe) modalDetalhe.hide();

                        const form = document.getElementById('formInteresse');
                        form.action = `/interesse/registrar/${data.id}`;
                        

                        const inputQtde = document.getElementById('inputQtdeDesejada');
                        const disponivel = parseInt(data.qtde_disponivel ?? data.qtde_ofertada ?? 0);
                        
                        inputQtde.value = disponivel > 0 ? 1 : 0;
                        inputQtde.min = disponivel > 0 ? 1 : 0;
                        inputQtde.max = disponivel;
                        inputQtde.placeholder = `Máx: ${disponivel}`;

                        setTimeout(() => {
                            const modalRegistro = bootstrap.Modal.getOrCreateInstance(modalConfirmar);
                            modalRegistro.show();
                        }, 400);
                    };

                    // --- Parte do Carrossel (Seu código original mantido) ---
                    let fotos = [];
                    try {
                        fotos = JSON.parse(data.fotos_paths) || [];
                    } catch(e) { fotos = []; }

                    let carrosselHtml = '<div class="alert alert-light text-center border">Sem imagens disponíveis</div>';
                    if (fotos.length > 0) {
                        carrosselHtml = `
                            <div id="carouselOferta" class="carousel slide mb-4" data-bs-ride="carousel">
                                <div class="carousel-inner rounded shadow-sm" style="background: #eee;">
                                    ${fotos.map((path, index) => `
                                        <div class="carousel-item ${index === 0 ? 'active' : ''}">
                                            <img src="/storage/${path.replace('public/', '')}" class="d-block w-100" style="height: 350px; object-fit: contain;">
                                        </div>
                                    `).join('')}
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselOferta" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselOferta" data-bs-slide="next">
                                    <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
                                </button>
                            </div>`;
                    }

                    // 2. Preenchimento dos dados solicitados
                    conteudo.innerHTML = `
                        ${carrosselHtml}
                        <h3 class="text-primary mb-3 fs-5">${data.nome}</h3>
                        <div class="row mb-3">
                            <div class="col-md-6 fs-5">
                                <p class="mb-1 fs-5"><strong>Secretaria:</strong> ${data.secretaria?.nome?? 'Não informada'}</p>
                                <p class="mb-1 fs-5"><strong>Unidade Ofertante:</strong> ${data.unidade?.nome ?? '—'}</p>
                            </div>
                            <div class="col-md-6 text-md-end fs-5">
                                <p class="mb-1"><strong>Quantidade Total Ofertada:</strong> ${data.qtde_ofertada}</p>
                                <p class="mb-1"><strong>Quantidade Disponível:</strong> <span class="badge bg-info">${data.qtde_disponivel ?? data.qtde_ofertada}</span></p>
                            </div>
                        </div>
                        <hr>
                        <h6 class="fs-5"><strong>Descrição do Produto:</strong></h6>
                        <p class="text-muted fs-5">${data.descricao ?? 'Sem descrição detalhada.'}</p>
                        
                        <div class="bg-light p-3 rounded border mt-3 fs-5">
                            <h6 class="fs-5"><strong>Informações para Contato:</strong></h6>
                            <p class="mb-1"><strong>Responsável:</strong> ${data.ofertante_nome}</p>
                            <p class="mb-1"><strong>Telefone:</strong> ${data.ofertante_telefone ?? 'Não informado'}</p>
                            <p class="mb-0"><strong>E-mail:</strong> <a href="mailto:${data.ofertante_email}">${data.ofertante_email}</a></p>
                        </div>
                    `;

                    // 3. Badge de Status dinâmico
                    const hoje = new Date();
                    hoje.setHours(0, 0, 0, 0);

                    // 2. Criar objeto de validade da oferta (vinda do banco)
                    const dataOferta = new Date(data.data_oferta + 'T00:00:00');

                    // 3. SOBRESCREVER o status se a data já passou
                    let statusExibicao = data.status; 

                    if (dataOferta < hoje) {
                        statusExibicao = 'expirado'; // Força o status correto
                    }

                    if (data.qtde_disponivel <= 0) {
                        statusExibicao = 'esgotado';
                    }

                    // 4. Mapeamento para o Badge
                    const statusMap = {
                        'disponivel': { label: 'Disponível', class: 'bg-success' },
                        'em_analise': { label: 'Em Análise', class: 'bg-warning text-dark' },
                        'esgotado': { label: 'Esgotado', class: 'bg-dark' },
                        'expirado': { label: 'Expirado', class: 'bg-danger' }
                    };

                    const st = statusMap[statusExibicao] || { label: statusExibicao, class: 'bg-secondary' };

                    // 5. Inserir no HTML do modal
                    statusContainer.innerHTML = `<span class="badge ${st.class} p-2 fs-6">Status: ${st.label}</span>`;

                    // Bloquear o botão de interesse para ofertas expiradas
                    const btnInteresse = document.getElementById('btnAbrirConfirmacao');
                    if (statusExibicao === 'expirado' || statusExibicao === 'esgotado') {
    // Nesses casos o botão MORRE (some)
                        btnInteresse.style.display = 'none';
                    } else if (statusExibicao === 'em_analise') {
                        // Se está em análise, você pode mostrar o botão mas bloqueado
                        btnInteresse.style.display = 'inline-block';
                        btnInteresse.disabled = true;
                        btnInteresse.innerText = 'Oferta em Análise';
                        btnInteresse.classList.replace('btn-success', 'btn-warning');
                    } else {
                        // Caso contrário (disponível), o botão fica normal
                        btnInteresse.style.display = 'inline-block';
                        btnInteresse.disabled = false;
                        btnInteresse.innerText = 'Tenho Interesse';
                    }
                })
                .catch(error => {
                    console.error(error);
                    conteudo.innerHTML = '<div class="alert alert-danger">Erro ao carregar dados. Tente novamente.</div>';
                });
        });
    }
});
</script>
@endpush
