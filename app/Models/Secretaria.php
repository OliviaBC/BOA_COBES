<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secretaria extends Model
{
    use HasFactory;
    
    protected $fillable = ['nome'];
    public function units() { return $this->hasMany(Unit::class); }
    public function offers(){ return $this->hasMany(Offer::class); }

}
