<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('recibos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('interesse_id')->nullable();
            $table->unsignedBigInteger('ofertas_id')->nullable();
            $table->enum('tipo', ['retirada', 'cancelamento', 'baixa']);
            $table->string('pdf_path', 255);
            $table->timestamps();
        });
    
    }

    public function down(): void
    {
        Schema::dropIfExists('recibos');
    }
};
