<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{

    use Notifiable;
    
    use HasFactory, Notifiable;

    protected $fillable = [
        'nome_completo',
        'email_institucional',
        'rf',
        'secretaria',
        'unidade',
        'password',
        'perfil',
        'login',
    ];

    public function getEmailForPasswordReset()
    {
        return $this->email_institucional;
    }

    public function username()
    {
        return 'login';
    }
}


