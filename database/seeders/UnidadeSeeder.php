<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UnidadeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $unidades = [
            'COBES',
            'AJ',
            'COTIC',
            'COEGE'
    ];

    foreach ($unidades as $uni) {
        \App\Models\Unidade::create(['nome' => $uni]);
    }
}
}