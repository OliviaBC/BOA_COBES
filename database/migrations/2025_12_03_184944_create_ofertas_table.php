
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfertasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ofertas', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); 
            $table->integer('quantidade'); 
            $table->string('foto')->nullable(); 
            $table->foreignId('categoria_id')->constrained('categorias'); 
            $table->enum('status', ['disponivel', 'em_analise', 'esgotado', 'expirado'])->default('disponivel'); 
            $table->date('expira_em')->nullable(); 
            $table->string('unidade'); 
            $table->string('secretaria')->nullable(); 
            $table->string('contato_nome')->nullable();
            $table->string('contato_telefone')->nullable();
            $table->string('contato_email')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ofertas');
    }
}
