
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
  <div class="row justify-content-center">
    <div class="col-12 col-xl-10">
      <div class="card shadow-sm border-1">
        <div class="card-header bg-white border-0">
          <h3 class="mb-0">Cadastrar Oferta</h3>
          <hr>
        </div>
        
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

        <div class="card-body">
          <form method="POST" action="{{ route('ofertas.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- 1) Nome do equipamento --}}
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Nome do equipamento</label>
                <input type="text" name="nome" class="form-control" value="{{ old('nome') }}" required>
                @error('nome') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

             {{-- Unidade Ofertante --}}
            <div class="col-12 col-md-6">
                <label class="form-label">Unidade Ofertante</label>
                <select name="unidade_id" class="form-select" required>
                    <option value="">Selecione...</option>
                    @foreach($unidades as $unidade)
                        <option value="{{ $unidade->id }}" {{ old('unidade_id') == $unidade->id ? 'selected' : '' }}>
                            {{ $unidade->nome }}
                        </option>
                    @endforeach
                </select>
                @error('unidade_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Secretaria --}}
            <div class="col-12 col-md-6">
                <label class="form-label">Secretaria</label>
                <select name="secretaria_id" class="form-select" required>
                    <option value="">Selecione...</option>
                    @foreach($secretarias as $secretaria)
                        <option value="{{ $secretaria->id }}" {{ old('secretaria_id') == $secretaria->id ? 'selected' : '' }}>
                            {{ $secretaria->nome }}
                        </option>
                    @endforeach
                </select>
                @error('secretaria_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- 4) Categoria (lista fixa) --}}
            <div class="row g-3 mt-0">
              <div class="col-12 col-md-6">
                <label class="form-label">Categoria</label>
                  <select name="categoria_id" class="form-select" required>
                      <option value="">Selecione...</option>
                      @foreach($categorias as $categoria)
                          <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                              {{ $categoria->nome }}
                          </option>
                      @endforeach
                  </select>

                @error('categoria') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- 5) Descrição --}}
            <div class="row g-3 mt-0">
              <div class="col-12">
                <label class="form-label">Descrição</label>
                <textarea name="descricao" class="form-control" rows="3">{{ old('descricao') }}</textarea>
                @error('descricao') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- 6) Data da Oferta --}}
            <div class="row g-3 mt-0">
              <div class="col-12 col-md-4">
                <label class="form-label">Data da Oferta</label>
                <input type="date" name="data_oferta" class="form-control" value="{{ old('data_oferta') }}" required>
                @error('data_oferta') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              {{-- 7) Nº Processo SEI --}}
              <div class="col-12 col-md-4">
                <label class="form-label">Nº Processo SEI</label>
                <input type="text" name="processo_sei" class="form-control" value="{{ old('processo_sei') }}">
                @error('processo_sei') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              {{-- 8) Quantidade Ofertada --}}
              <div class="col-12 col-md-4">
                <label class="form-label">Quantidade Ofertada</label>
                <input type="number" name="qtde_ofertada" class="form-control" min="1" value="{{ old('qtde_ofertada') }}" required>
                @error('qtde_ofertada') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- 9) Nome do Ofertante (mesmo do cadastro) --}}
            <div class="row g-3 mt-0">
              <div class="col-12 col-md-6">
                <label class="form-label">Nome do Ofertante</label>
                <input type="text" name="ofertante_nome" class="form-control"
                       value="{{ old('ofertante_nome', $nomeOfertante ?? '') }}" required {{ isset($nomeOfertante) ? 'readonly' : '' }}>
                @error('ofertante_nome') <small class="text-danger">{{ $message }}</small> @enderror
              </div>

              {{-- 10) E-mail do Ofertante (mesmo do cadastro) --}}
              <div class="col-12 col-md-6">
                <label class="form-label">E-mail do Ofertante</label>
                <input type="email" name="ofertante_email" class="form-control"
                       value="{{ old('ofertante_email', $emailOfertante ?? '') }}" required {{ isset($emailOfertante) ? 'readonly' : '' }}>
                @error('ofertante_email') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- 11) Valor Estimado (por item) --}}
            <div class="row g-3 mt-0">
              <div class="col-12 col-md-4">
                <label class="form-label">Valor Estimado (por item)</label>
                <input type="number" step="0.01" name="valor_estimado" class="form-control"
                       value="{{ old('valor_estimado') }}" required>
                @error('valor_estimado') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- 12) Campo de Adicionar Foto (png, jpeg, gif; mín. 3 / máx. 5) --}}
            <div class="row g-3 mt-0">
              <div class="col-12">
                <label class="form-label">Fotos (mín. 3 / máx. 5)</label>
                <input id="fotosInput" type="file" name="fotos[]" class="form-control"
                       multiple accept="image/png,image/jpeg,image/gif" required>
             <!--   @error('fotos') <small class="text-danger d-block">{{ $message }}</small> @enderror
                @error('fotos.*') <small class="text-danger d-block">{{ $message }}</small> @enderror -->
                <small class="text-muted">Formatos aceitos: PNG, JPEG, GIF. Tamanho máx.: 4MB cada.</small>
              </div>
            </div>

            {{-- 13) Botões (Enviar Oferta / Cancelar) --}}
            <div class="d-flex justify-content-end gap-2 mt-3">
              <a href="{{ route('ofertas.index') }}" class="btn btn-secondary">Cancelar</a>
              <button type="submit" class="btn btn-primary">Enviar Oferta</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Validação simples no front: mínimo 3 e máximo 5 fotos --}}
<script>
  document.getElementById('fotosInput')?.addEventListener('change', function() {
    const count = this.files.length;
    if (count < 3 || count > 5) {
      alert('Selecione no mínimo 3 e no máximo 5 fotos.');
      this.value = '';
    }
  });
</script>
@endsection
