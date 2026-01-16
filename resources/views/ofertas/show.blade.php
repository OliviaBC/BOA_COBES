@extends('layouts.app')

@section('content')
    <div class="card">
        <img src="..." />
        <h3>{{ $oferta->nome }}</h3>
        
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalInteresse">
            Tenho Interesse
        </button>
    </div>

    <div class="modal fade" id="modalInteresse" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('interesse.store', $oferta->id) }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Confirmar Interesse</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Quantidade:</label>
                        <input type="number" name="quantidade" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Seu Telefone:</label>
                        <input type="text" name="telefone" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                    <button type="submit" class="btn btn-success">Confirmar</button>
                </div>
            </form>
            </div>
    </div>
@endsection