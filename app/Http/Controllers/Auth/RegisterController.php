<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    // Exibe o formulário
    public function showRegistrationForm()
    {
        return view('usuarios.create'); // Garanta que este é o caminho da sua view
    }


    // Processa o cadastro
    public function register(Request $request)
    {
        // 1. Validação (usando a lógica que você já tem)
        $this->validator($request->all())->validate();

        // 2. Cria o usuário e dispara o e-mail de senha
        $user = $this->create($request->all());

        // 3. Acesso Direto: Loga o usuário imediatamente
        Auth::login($user);

        // 4. Redireciona para ofertas
        return redirect('/')->with('success', 'Cadastro realizado! Verifique seu e-mail para definir sua senha.');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'nome_completo'       => ['required', 'string', 'max:255'],
            'email_institucional' => ['required', 'string', 'email', 'max:255', 'unique:users,email_institucional'],
            'rf'                  => ['required', 'string'],
            'secretaria'          => ['required', 'string'],
            'unidade'             => ['required', 'string'],
            'login'               => ['required', 'string', 'unique:users,login'],
        ]);
    }

    protected function create(array $data)
    {
        $user = User::create([
            'nome_completo'       => $data['nome_completo'],
            'email_institucional' => $data['email_institucional'],
            'rf'                  => $data['rf'],
            'secretaria'          => $data['secretaria'],
            'unidade'             => $data['unidade'],
            'login'               => $data['login'],
            'password'            => Hash::make(Str::random(24)),
        ]);

        // Dispara a notificação de senha conforme a instrução
        $token = Password::createToken($user);
        $user->sendPasswordResetNotification($token);

        return $user;
    }
}