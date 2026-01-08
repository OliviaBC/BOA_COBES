<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secretaria extends Model
{
    use HasFactory;
    
    protected $fillable = ['nome'];
    public function unidade() { return $this->hasMany(Unidade::class); }
    public function ofertas(){ return $this->hasMany(Ofertas::class); }

}
