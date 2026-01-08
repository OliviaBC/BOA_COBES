
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabela de categorias de ofertas.
 */
return new class extends Migration {
    public function up(): void {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);                
            $table->timestamps();
        });
     /*   Schema::create('status', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });*/
    }
    public function down() {
        Schema::dropIfExists('categorias');
       // Schema::dropIfExists('status');
    }
};