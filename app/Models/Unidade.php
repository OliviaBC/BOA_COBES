<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unidade extends Model
{
    use HasFactory;
    
    protected $fillable = ['secretariat_id','nome'];
    public function secretariat(){ return $this->belongsTo(Secretariat::class); }
    public function offers(){ return $this->hasMany(Offer::class); }

}
