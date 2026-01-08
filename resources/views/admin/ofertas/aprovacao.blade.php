<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="fw-bold mb-0">Ofertas Aguardando Aprovação</h5>
    </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Secretaria</th>
                    <th>Unidade</th>
                    <th>Categoria</th>
                    <th>Equipamento</th>
                    <th>Quantidade</th>
                    <th class="text-center">Ação</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ofertasAprovacao as $oferta)
                <tr>
                    <td>{{ $oferta->secretaria->nome }}</td>
                    <td>{{ $oferta->unidade->nome }}</td>
                    <td>{{ $oferta->categoria->nome }}</td>
                    <td class="fw-bold text-primary">{{ $oferta->nome }}</td>
                    <td>{{ $oferta->qtde_ofertada }}</td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-info text-white" onclick="abrirModalAnalise({{ $oferta->id }})">
                            Analisar
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal de Decisão Administrativa --}}
<div class="modal fade" id="modalAnalise" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Decisão de Oferta: #123</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                {{-- Dados da Oferta aqui --}}
                <div class="mb-3">
                    <label class="fw-bold">Justificativa (para Recusa ou Pendência):</label>
                    <textarea class="form-control" rows="3" placeholder="Escreva o motivo aqui..."></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 d-flex justify-content-between">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <div>
                    <button class="btn btn-warning" onclick="statusPendente()">Detalhar (Pendência)</button>
                    <button class="btn btn-danger" onclick="recusarOferta()">Recusar</button>
                    <button class="btn btn-success px-4" onclick="aprovarOferta()">APROVAR</button>
                </div>
            </div>
        </div>
    </div>
</div>