<?php
    
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
                'nome_completo' => 'required|string|max:150',
                'email_institucional' => 'required|email|unique:users,email_institucional',
                'rf' => ['required', 'regex:/^\d{3}\.\d{3}\.\d$/'],
                'secretaria' => 'required|string|max:100',
                'unidade' => 'required|string|max:100',
                'password' => 'required|min:8'
            ]);

            $user = User::create([
                'nome_completo' => $request->nome_completo,
                'email_institucional' => $request->email_institucional,
                'rf' => $request->rf,
                'secretaria' => $request->secretaria,
                'unidade' => $request->unidade,
                'password' => Hash::make($request->password)
            ]);

            // 👇 loga o usuário
            Auth::login($user);

            // 👇 envia o e-mail de confirmação
        /*    $user->sendEmailVerificationNotification();*/

            return redirect('/')
                ->with('success', 'Cadastro realizado! Verifique seu e-mail.');
        }
    }
