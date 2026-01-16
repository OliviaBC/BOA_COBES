<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interesse extends Model
{
    protected $fillable = [
        'oferta_id', 'user_id', 'qtde_desejada', 'telefone', 
        'confirmed_at', 'recibo_issued_at', 'canceled_at'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function oferta() {
        return $this->belongsTo(Oferta::class);
    }
}