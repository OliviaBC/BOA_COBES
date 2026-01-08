
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabela de recibos de interesse.
 * - Armazena tipo (retirada/cancelamento), número, caminho do PDF e quem emitiu.
 */
return new class extends Migration {
    public function up(): void {
        Schema::create('recibos_interesse', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interesse_id')->constrained('interesses')
                  ->cascadeOnUpdate()->cascadeOnDelete();
            $table->enum('tipo', ['retirada', 'cancelamento']);
            $table->string('numero', 40)->unique();         // numeração controlada pela aplicação
            $table->string('arquivo_pdf_path', 255)->nullable();
            $table->foreignId('emitido_por_user_id')->nullable()->constrained('users')
                  ->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('emitido_em')->nullable();

            $table->timestamps();

            $table->index(['tipo', 'emitido_em']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('recibos_interesse');
    }
};
