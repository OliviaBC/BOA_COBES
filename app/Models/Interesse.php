<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interesse extends Model
{
    use HasFactory;

   // protected $fillable = ['ofertas_id','users_id','status'];
    protected $fillable = ['ofertas_id','users_id'];
    public function ofertas(){ 
        return $this->belongsTo(Oferta::class); 
    }

    public function user(){ 
        return $this->belongsTo(User::class); 
    }

}
