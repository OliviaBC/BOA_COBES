
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabela de fotos da oferta.
 * - Armazena caminho/ordem. A validação de min=3 e max=5 é feita na aplicação.
 */
return new class extends Migration {
    public function up(): void {
        Schema::create('fotos_oferta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oferta_id')->constrained('ofertas')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('caminho_arquivo', 255); 
            $table->unsignedTinyInteger('ordem')->default(1); // ex.: 1..5
            $table->timestamps();

            $table->unique(['oferta_id', 'ordem']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('fotos_oferta');
    }
};
