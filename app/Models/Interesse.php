<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interesse extends Model
{
    use HasFactory;

    protected $fillable = ['ofertas_id','users_id','status'];
    public function offer(){ return $this->belongsTo(Offer::class); }
    public function user(){ return $this->belongsTo(User::class); }

}
