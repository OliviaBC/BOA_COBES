<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('interesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oferta_id')->constrained('ofertas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->unsignedInteger('qtde_desejada');
            $table->string('telefone')->nullable();
         //   $table->enum('status', ['pendente_recibo','confirmado','cancelado']);
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('recibo_issued_at')->nullable();
            $table->timestamp('canceled_at')->nullable();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('interesses'); }
};
