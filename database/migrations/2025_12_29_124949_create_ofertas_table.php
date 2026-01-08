<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ofertas', function (Blueprint $table) {
            $table->id();

            // 1) Identificação Básica
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->date('data_oferta');
            $table->string('processo_sei')->nullable();

            // 2) Relacionamentos (FKs)
            $table->foreignId('unidade_id')->constrained('unidades')->restrictOnDelete();
            $table->foreignId('secretaria_id')->constrained('secretarias')->restrictOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();

            // 3) Gestão de Quantidades (Adicionado qtde_disponivel para controle de estoque)
            $table->unsignedInteger('qtde_ofertada');
            $table->unsignedInteger('qtde_disponivel')->default(0); // Para saber quanto ainda resta

            // 4) Informações do Ofertante (Adicionado Telefone e RF conforme pedido)
            $table->string('ofertante_nome');
            $table->string('ofertante_email');
            $table->string('ofertante_telefone')->nullable(); // Novo
            $table->string('ofertante_rf')->nullable();       // Novo (Registro Funcional)

            // 5) Financeiro e Mídia
            $table->decimal('valor_estimado', 12, 2)->default(0);
            $table->json('fotos_paths')->nullable();

            // 6) Gestão Administrativa (A parte mais importante para a nova tela)
            $table->string('status')->default('em_analise'); 
            // Sugestão de status: 'em_analise', 'disponivel', 'pendente', 'recusada', 'esgotada'

            $table->timestamp('data_expiracao')->nullable(); // Para a regra dos 15 dias
            $table->text('justificativa_admin')->nullable(); // Para os motivos de recusa ou detalhamento

            $table->timestamps();

            // Índices para performance
            $table->index(['status', 'data_expiracao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ofertas');
    }
};