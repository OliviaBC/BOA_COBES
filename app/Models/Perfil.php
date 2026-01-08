<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    use HasFactory;

    protected $table = 'perfis';

    const ADMINISTRADOR = 1;
    const OFERTANTE = 2;
    const CONVIDADO = 3;
}
