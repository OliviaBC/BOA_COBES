<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>


@extends('layouts.app')

@section('title', 'Ofertas')

@section('content')
<div style="background: var(--bg-navbar); color: var(--text-navbar); padding: 3rem; border-radius: 16px; margin-bottom: 2rem; text-align: center;">
    <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 32px;">
        <i class=""></i>
    </div>
    <h1 style="font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">Tela de Ofertas</h1>
</div>

<div class="container-fluid py-4 px-3 px-md-5">
    <div class="row g-4">
        {{-- Menu lateral: col-xl-2 para ser mais esguio em telas grandes --}}
        <aside class="col-12 col-md-3 col-xl-2 mb-4">
            @include('components.menu')
        </aside>

        {{-- Conteúdo principal: col-xl-10 para ocupar o resto da tela larga --}}
        <main class="col-12 col-md-9 col-xl-10">
            <div class="d-flex justify-content-end mb-4">
                <a href="{{ route('ofertas.create') }}" class="btn btn-primary shadow-sm">
                    <i class="fas fa-plus"></i> Cadastrar Oferta
                </a>
            </div>

            {{-- Grid de cards ajustada para até 6 por linha em telas muito grandes (xxl) --}}
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xxl-5 g-4">
                @forelse ($ofertas as $oferta)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0">
                            @php 
                                $fotos = json_decode($oferta->fotos_paths) ?? []; 
                            @endphp

                            <div class="position-relative">
                                @if(count($fotos) > 0)
                                    <img src="{{ Storage::url($fotos[0]) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $oferta->nome }}">
                                @else
                                    <img src="{{ asset('images/sem-imagem.png') }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Sem imagem">
                                @endif
                            </div>

                            <div class="card-body d-flex flex-column p-3">
                                <h5 class="card-title text-primary fw-bold mb-3" style="min-height: 48px;">{{ $oferta->nome }}</h5>
                                
                                <div class="mb-3 text-muted" style="font-size: 0.95rem;">
                                    <p class="mb-1"><strong>Qtd:</strong> {{ $oferta->qtde_ofertada }}</p>
                                    <p class="mb-1 text-truncate"><strong>Unidade:</strong> {{ $oferta->unidade->nome ?? '—' }}</p>
                                    
                                    @php
                                        $dataOferta = \Carbon\Carbon::parse($oferta->data_oferta);
                                        $estaExpirada = $dataOferta->isPast() && !$dataOferta->isToday();
                                    @endphp

                                    <p class="mb-1">
                                        <strong>Data:</strong> 
                                        <span class="{{ $estaExpirada ? 'text-danger fw-bold' : '' }}">
                                            {{ $dataOferta->format('d/m/Y') }}
                                        </span>
                                    </p>
                                </div>

                                <div class="mt-auto">
                                    <div class="mb-3">
                                        @if($estaExpirada)
                                            <span class="badge bg-danger w-100">Expirado</span>
                                        @elseif($oferta->status === 'disponivel')
                                            <span class="badge bg-success w-100">Disponível</span>
                                        @else
                                            <span class="badge bg-secondary w-100">{{ ucfirst($oferta->status) }}</span>
                                        @endif
                                    </div>

                                    <button type="button" 
                                            class="btn btn-outline-primary w-100" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#detalheOfertaModal" 
                                            data-offer-id="{{ $oferta->id }}">
                                        Detalhes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="alert alert-info">Nenhuma oferta encontrada.</div>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $ofertas->links() }}
            </div>
        </main>
    </div>
</div>

{{-- Modal Único --}}
<div class="modal fade" id="detalheOfertaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white" style ="backgournd: var(--bg-navbar);">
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
                    <button type="button" class="btn btn-success" id="btnTenhoInteresse">Tenho Interesse</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Bootstrap JS (Importante se não estiver no layout principal) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('detalheOfertaModal');
    
    if (modalElement) {
        modalElement.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-offer-id');
            const conteudo = document.getElementById('detalheOfertaConteudo');
            const statusContainer = document.getElementById('statusBadgeContainer');

            // Limpa o estado anterior
            conteudo.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>';
            statusContainer.innerHTML = '';

            fetch(`/ofertas/${id}`, { headers: { 'Accept': 'application/json' } })
                .then(response => response.json())
                .then(data => {
                    // 1. Montagem do Carrossel de Imagens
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
                                <p class="mb-1 fs-5"><strong>Secretaria:</strong> ${data.secretaria?.nome ?? 'Não informada'}</p>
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
                    const statusMap = {
                        'disponivel': { label: 'Disponível', class: 'bg-success' },
                        'em_analise': { label: 'Em Análise', class: 'bg-warning text-dark' },
                        'esgotado': { label: 'Esgotado', class: 'bg-dark' },
                        'expirado': { label: 'Expirado', class: 'bg-danger' }
                    };
                    const st = statusMap[data.status] || { label: data.status, class: 'bg-secondary' };
                    statusContainer.innerHTML = `<span class="badge ${st.class} p-2 fs-6">Status: ${st.label}</span>`;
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
