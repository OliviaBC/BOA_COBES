@extends('layouts.app')
@section('content')
<h2>Ofertas Publicadas</h2>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
        <h5 class="fw-bold mb-0 text-primary">Ofertas Publicadas</h5>
        </div>
    <div class="table-responsive p-3">
        <table class="table table-hover align-middle border-light">
            <thead class="bg-light">
                <tr class="small text-muted text-uppercase">
                    <th>Equipamento</th>
                    <th>Localização (Sec/Unid)</th>
                    <th>Qtd (Ofert/Vend)</th>
                    <th>Status</th>
                    <th>Expiração</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ofertas as $oferta)
                <tr>
                    <td class="fw-bold">{{ $oferta->nome }}</td>
                    <td><span class="badge bg-secondary opacity-75">{{ $oferta->secretaria->sigla }}</span> {{ $oferta->unidade->nome }}</td>
                    <td>{{ $oferta->qtde_ofertada }} / {{ $oferta->qtde_vendida ?? 0 }}</td>
                    <td>
                        {{-- O Accessor do Model entra em ação aqui --}}
                        @if($oferta->status == 'expirado')
                            <span class="badge bg-danger">Expirado</span>
                        @else
                            <span class="badge bg-success">Disponível</span>
                        @endif
                    </td>
                    <td class="small">{{ $oferta->data_expiracao ? $oferta->data_expiracao->format('d/m/Y') : '-' }}</td>
                    <td class="text-end">
                        <a href="#" class="btn btn-outline-primary btn-sm"><i class="fas fa-edit"></i></a>
                        @if($oferta->status == 'expirado')
                        <a href="{{ route('admin.ofertas.termo', $oferta) }}" class="btn btn-dark btn-sm shadow-sm">
                            <i class="fas fa-file-pdf me-1"></i> Termo de Baixa
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
