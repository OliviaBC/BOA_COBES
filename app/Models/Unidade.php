<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unidade extends Model
{
    use HasFactory;
    
    protected $fillable = ['secretaria_id','nome'];
    public function secretaria(){ 
        return $this->belongsTo(Secretaria::class); 
    }

    public function ofertas(){ 
        return $this->hasMany(Oferta::class); 
    }

}
