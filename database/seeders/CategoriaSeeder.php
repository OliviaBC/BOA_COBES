<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        $categorias = [
            'Mobiliário',
            'Informática',
            'Material de Escritório',
            'Máquinas e Equipamentos',
            'Eletrodomésticos',
            'Linha Branca',
            'Itens Diversos'
    ];

    foreach ($categorias as $cat) {
        \App\Models\Categoria::create(['nome' => $cat]);

    }
}
}