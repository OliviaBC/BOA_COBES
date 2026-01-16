
@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
  <div class="row justify-content-center">
    <div class="col-12 col-xl-10">
      <div class="card shadow-sm border-1">
        <div class="card-header bg-white border-0">
          <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 5px solid #15359cff;">
                <h3 style="color: #1e293b; margin-bottom: 0.5rem; font-size: 1.1rem; font-weight: 600;">
          <h3 class="mb-0" >Cadastrar Oferta</h3>
           <p style="color: #64748b; margin: 0; font-size: 1.2rem;">Preencha os dados para cadastrar sua oferta</p>
        </div>
        <hr>
        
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

         {{-- Container principal do formulário --}}
<div class="row g-3 my-2">
    
    {{-- 1) Unidade Ofertante --}}
    <div class="col-md-4 ">
        <label class="form-label">Unidade Ofertante</label>
        <select name="unidade_id" style="height: 48px" class="form-select form-select-sm" required>
            <option value="" >Selecione...</option>
            @foreach($unidades as $unidade)
                <option value="{{ $unidade->id }}" {{ old('unidade_id') == $unidade->id ? 'selected' : '' }}>
                    {{ $unidade->nome }}
                </option>
            @endforeach
        </select>
        @error('unidade_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- 2) Secretaria --}}
    <div class="col-md-4">
        <label class="form-label ">Secretaria</label>
        <select name="secretaria_id" style="height: 48px" class="form-select form-select-sm" required>
            <option value="">Selecione...</option>
            @foreach($secretarias as $secretaria)
                <option value="{{ $secretaria->id }}" {{ old('secretaria_id') == $secretaria->id ? 'selected' : '' }}>
                    {{ $secretaria->nome }}
                </option>
            @endforeach
        </select>
        @error('secretaria_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    {{-- 3) Categoria --}}
    <div class="col-md-4">
        <label class="form-label ">Categoria</label>
        <select name="categoria_id" style="height: 48px" class="form-select form-select-sm" required>
            <option value="">Selecione...</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->nome }}
                </option>
            @endforeach
        </select>
        @error('categoria_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>


      </div> {{-- Fecha a linha --}}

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
                <input type="text" name="processo_sei" class="form-control" value="{{ old('processo_sei') }}" placeholder="60xx.202x/0000xxx-x">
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

             <div class="row g-3 my-2">
              {{-- Telefone de Contato --}}
              <div class="col-12 col-md-6">
                  <label class="form-label ">Telefone de Contato</label>
                  <input type="text" name="ofertante_telefone" id="telefone" 
                        class="form-control form-control-sm" 
                        placeholder="(11) 3000-0000" 
                        value="{{ old('ofertante_telefone') }}" required>
              </div>

              {{-- Valor Estimado --}}
              <div class="col-12 col-md-6">
                  <label class="form-label ">Valor Estimado (por item)</label>
                  <div class="input-group input-group-sm">
                      <span class="input-group-text bg-light border-end-0">R$</span>
                      <input type="text" name="valor_estimado" 
                            class="form-control ps-1" 
                            placeholder="0,00" 
                            value="{{ old('valor_estimado') }}" style="height: 48px">
                  </div>
              </div>
          </div>
                      

            {{-- 12) Campo de Adicionar Foto (png, jpeg, gif; mín. 3 / máx. 5) --}}
           <div class="mb-3">
              <label class="form-label fs-6 my-3">Fotos (mín. 3 / máx. 5)</label>
              
              <div class="d-flex flex-wrap gap-2 align-items-center">
                  <div id="preview-container" class="d-flex flex-wrap gap-2"></div>

                  <label for="foto-upload" id="btn-add-photo" class="btn btn-outline-primary d-flex align-items-center justify-content-center" 
                        style="width: 70px; height: 70px; border-style: dashed; border-width: 2px;">
                      <i class="fa-solid fa-plus"></i>
                  </label>
              </div>

              {{-- Adicione name="fotos[]" e multiple --}}
<input type="file" id="foto-upload" name="fotos[]" class="d-none" accept="image/*" multiple>
              <small class="text-muted d-block mt-2" style="font-size: 0.9rem;">
                  Formatos aceitos: PNG, JPEG, GIF.
              </small>
          </div>
          
            <div class="d-flex justify-content-end gap-2 mt-3">
              <button type="button" onclick="window.history.back();" class="btn btn-secondary">
                  Cancelar
              </button>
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
  document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('foto-upload');
    const previewContainer = document.getElementById('preview-container'); // Use o ID correto do seu HTML
    const labelAdd = document.getElementById('btn-add-photo');
    
    // Objeto que segura os arquivos reais para o envio
    let listaArquivos = new DataTransfer();

    input.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        
        files.forEach(file => {
            if (listaArquivos.files.length >= 5) return;

            // Adiciona o arquivo à nossa lista real
            listaArquivos.items.add(file);
            
            const reader = new FileReader();
            reader.onload = function(event) {
                const div = document.createElement('div');
                div.className = 'position-relative';
                // Criamos um ID único para cada miniatura para poder remover depois
                const fileId = Math.random().toString(36).substr(2, 9);
                div.setAttribute('data-id', fileId);

                div.innerHTML = `
                    <img src="${event.target.result}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center shadow-sm" 
                            style="width: 20px; height: 20px; margin: -5px; border-radius: 50%; font-size: 10px;" 
                            onclick="removerFotoDoUpload('${fileId}')">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                `;
                previewContainer.appendChild(div);
                atualizarEstadoBotao();
            };
            reader.readAsDataURL(file);
        });

        // Sincroniza os arquivos da nossa lista com o input real
        input.files = listaArquivos.files;
    });

    window.removerFotoDoUpload = function(id) {
        const elemento = document.querySelector(`[data-id="${id}"]`);
        const index = Array.from(previewContainer.children).indexOf(elemento);
        
        // Remove da visualização
        elemento.remove();
        
        // Remove da lista real de arquivos
        const novaLista = new DataTransfer();
        for (let i = 0; i < listaArquivos.files.length; i++) {
            if (i !== index) novaLista.items.add(listaArquivos.files[i]);
        }
        listaArquivos = novaLista;
        input.files = listaArquivos.files; // Atualiza o input
        
        atualizarEstadoBotao();
    };

    function atualizarEstadoBotao() {
        if (listaArquivos.files.length >= 5) {
            labelAdd.style.display = 'none';
        } else {
            labelAdd.style.display = 'flex';
        }
    }

 
    
    // Nova Máscara para SEI
    $('#sei').mask('0000.0000/0000000-0');
});
</script>
@endsection
