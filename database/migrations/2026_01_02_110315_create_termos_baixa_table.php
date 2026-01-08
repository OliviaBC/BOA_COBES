
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabela de termos de baixa de equipamento.
 */
return new class extends Migration {
    public function up(): void {
        Schema::create('termos_baixa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oferta_id')->constrained('ofertas')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('numero', 40)->unique();
            $table->string('arquivo_pdf_path', 255)->nullable();
            $table->foreignId('emitido_por_user_id')->nullable()->constrained('users')
                  ->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('emitido_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('termos_baixa');
    }
};
