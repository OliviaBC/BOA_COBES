
@extends('layouts.app')

@section('title', 'Ofertas')

@section('content')
<div class="container py-4">

    {{-- Barra de filtros e busca --}}
    <form method="GET" action="{{ route('ofertas.index') }}" class="mb-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="categoria" class="form-label">Categoria</label>
                <select class="form-select" id="categoria" name="categoria">
                    <option value="">Todas</option>
                    @foreach(($categorias ?? []) as $cat)
                        <option value="{{ $cat->id }}" {{ (string)($categoriaId ?? '') === (string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->nome }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    @foreach(($statusOptions ?? []) as $key => $label)
                        <option value="{{ $key }}" {{ (string)($status ?? '') === (string)$key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="q" class="form-label">Busca</label>
                <input type="text" class="form-control" id="q" name="q"
                       value="{{ $texto ?? '' }}" placeholder="Digite palavras-chave...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </div>
    </form>

    {{-- Botão para cadastrar nova oferta --}}
    <div class="mb-3">
        <a href="{{ route('ofertas.create') }}" class="btn btn-success">
            Cadastrar Oferta
        </a>
    </div>

    {{-- Grid de cards de ofertas --}}
    <div class="row">
        @forelse($ofertas as $oferta)
            <div class="col-md-3 mb-4">
                {{-- O card vira o trigger do modal --}}
                <div class="card h-100 oferta-card"
                     role="button"
                     data-offer-id="{{ $oferta->id }}"
                     data-bs-toggle="modal"
                     data-bs-target="#detalheOfertaModal">

                    {{-- Imagem --}}
                    @php
                        $imgSrc = $oferta->foto
                            ? asset('storage/'.$oferta->foto)
                            : asset('images/placeholder.png'); // crie esse arquivo em public/images
                    @endphp
                    <img class="card-img-top" src="{{ $imgSrc }}" alt="Foto do item">

                    {{-- Corpo do card --}}
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2 text-truncate">{{ $oferta->nome }}</h5>
                        <p class="card-text mb-1"><strong>Unidade:</strong> {{ $oferta->unidade }}</p>
                        <p class="card-text mb-1"><strong>Qtd. disponível:</strong> {{ $oferta->quantidade }}</p>

                        @php $tempo = $oferta->tempoRestante(); @endphp
                        <p class="card-text mb-2">
                            <strong>Expira em:</strong>
                            @if($tempo === 'expirado')
                                <span class="badge bg-danger">Expirado</span>
                            @elseif($tempo)
                                <span class="badge bg-info">{{ $tempo }}</span>
                            @else
                                <span class="badge bg-secondary">—</span>
                            @endif
                        </p>

                        {{-- Badge de status --}}
                        @php
                            $status = $oferta->status;
                            $statusLabel = [
                                'disponivel' => 'Disponível',
                                'em_analise' => 'Em análise',
                                'esgotado'   => 'Esgotado',
                                'expirado'   => 'Expirado',
                            ][$status] ?? ucfirst($status);

                            $badgeClass = 'bg-secondary';
                            if ($status === 'disponivel') $badgeClass = 'bg-success';
                            elseif ($status === 'em_analise') $badgeClass = 'bg-warning text-dark';
                            elseif ($status === 'esgotado') $badgeClass = 'bg-dark';
                            elseif ($status === 'expirado') $badgeClass = 'bg-danger';
                        @endphp

                        <span class="mt-auto">
                            <span class="badge {{ $badgeClass }}">Status: {{ $statusLabel }}</span>
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Nenhuma oferta encontrada com os filtros informados.</div>
            </div>
        @endforelse
    </div>

    {{-- Paginação --}}
    <div class="d-flex justify-content-center">
        {{ $ofertas->links() }}
    </div>
</div>

{{-- Modal de detalhamento da oferta (Bootstrap 5) --}}
<div class="modal fade" id="detalheOfertaModal" tabindex="-1" aria-labelledby="detalheOfertaLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="detalheOfertaLabel" class="modal-title">Detalhamento da Oferta</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        {{-- Conteúdo carregado via fetch --}}
        <div id="detalheOfertaConteudo" class="py-4 text-center">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Carregando...</span>
            </div>
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-between">
        <div id="statusBadge"></div>

        {{-- Form "Tenho Interesse" (opcional) --}}
        <form id="tenhoInteresseForm" method="POST" class="ms-auto">
            @csrf
            <button type="submit" class="btn btn-primary">Tenho Interesse</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
.oferta-card .card-img-top {
    height: 160px;
    object-fit: cover;
}
.oferta-card:hover {
    box-shadow: 0 0 .5rem rgba(0,0,0,.15);
    transform: translateY(-2px);
    transition: all .2s;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('show.bs.modal', function (event) {
    const modal = document.getElementById('detalheOfertaModal');
    if (event.target !== modal) return; // só trata este modal

    const triggerEl = event.relatedTarget; // elemento que abriu o modal (o card)
    if (!triggerEl) return;

    const offerId = triggerEl.getAttribute('data-offer-id');

    const conteudo = document.getElementById('detalheOfertaConteudo');
    const statusBadge = document.getElementById('statusBadge');
    const interesseForm = document.getElementById('tenhoInteresseForm');

    // Estado inicial
    conteudo.innerHTML = `
        <div class="py-4 text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
        </div>
    `;
    statusBadge.innerHTML = '';
    // Ajusta action do form de interesse (se você tiver a rota)
    interesseForm.setAttribute('action', '{{ url("/ofertas") }}/' + ofertas_id + '/tenho-interesse');

    // Busca os dados da oferta (JSON)
    fetch('{{ url("/ofertas") }}/' + ofertas_id, { headers: { 'Accept': 'application/json' }})
        .then(r => {
            if (!r.ok) throw new Error('Oferta indisponível');
            return r.json();
        })
        .then(data => {
            const foto = data.foto_principal
                ? '{{ asset("storage") }}/' + data.foto_principal
                : '{{ asset("images/placeholder.png") }}';

            // Monta HTML do detalhamento
            const html = `
                <div class="row">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <img src="${foto}" alt="Foto do item" class="img-fluid rounded">
                    </div>
                    <div class="col-md-7">
                        <h4 class="mb-3">${data.titulo}</h4>
                        ${data.secretaria ? `<p class="mb-2"><strong>Secretaria:</strong> ${data.secretaria}</p>` : ''}
                        <p class="mb-2"><strong>Unidade ofertante:</strong> ${data.unidade ?? '-'}</p>
                        ${data.categoria ? `<p class="mb-2"><strong>Categoria:</strong> ${data.categoria}</p>` : ''}
                        <p class="mb-2"><strong>Descrição:</strong><br>${data.descricao ?? '-'}</p>
                        <p class="mb-2"><strong>Quantidade total disponibilizada:</strong> ${data.quantidade_total ?? '-'}</p>
                        <p class="mb-2"><strong>Quantidade total disponível:</strong> ${data.quantidade_disponivel ?? '-'}</p>
                        <p class="mb-2">
                            <strong>Expira em:</strong> ${data.expira_em ?? '—'}
                            ${data.tempo_restante && data.tempo_restante !== 'expirado'
                                ? ` (<span class="badge bg-info">${data.tempo_restante}</span>)` : ''}
                        </p>

                        <div class="mt-3">
                            <p class="mb-1"><strong>Contato:</strong></p>
                            <p class="mb-1">${data.contato?.nome ?? '-'}</p>
                            <p class="mb-1">${data.contato?.telefone ?? '-'}</p>
                            <p class="mb-1">${data.contato?.email ?? '-'}</p>
                        </div>
                    </div>
                </div>
            `;
            conteudo.innerHTML = html;

            // Badge de status
            let badgeClass = 'bg-secondary';
            let statusLabel = data.status;
            if (data.status === 'disponivel') { badgeClass = 'bg-success'; statusLabel = 'Disponível'; }
            else if (data.status === 'em_analise') { badgeClass = 'bg-warning text-dark'; statusLabel = 'Em análise'; }
            else if (data.status === 'esgotado')   { badgeClass = 'bg-dark'; statusLabel = 'Esgotado'; }
            else if (data.status === 'expirado')   { badgeClass = 'bg-danger'; statusLabel = 'Expirado'; }

            statusBadge.innerHTML = `<span class="badge ${badgeClass}">Status: ${statusLabel}</span>`;

            // Controle do botão "Tenho Interesse"
            const btn = interesseForm.querySelector('button');
            if (data.status === 'expirado' || data.status === 'esgotado') {
                btn.disabled = true;
                btn.textContent = 'Indisponível';
            } else {
                btn.disabled = false;
                btn.textContent = 'Tenho Interesse';
            }
        })
        .catch(err => {
            conteudo.innerHTML = `<div class="alert alert-danger">Não foi possível carregar a oferta. ${err.message}</div>`;
            const btn = interesseForm.querySelector('button');
            btn.disabled = true;
        });
});
</script>
@endpush
