<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Exibe o formulário de login
    public function showLoginForm()
    {
        return view('auth.login'); // sua view Blade
    }

    // Processa o login
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        // 1. Verifica se o login existe no banco
        $user = User::where('login', $request->login)->first();

        if (!$user) {
            // Se não existir, retorna com o erro específico que você quer mostrar
            return back()->withErrors([
                'login' => "Tentativa falhou para: {$request->login}"
            ])->withInput(); // Mantém o que o usuário digitou
        }

        // 2. Se o login existe, tenta autenticar a senha
        if (Auth::attempt(['login' => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        // 3. Se a senha estiver errada
        return back()->withErrors([
            'password' => 'Senha incorreta para este usuário.',
        ])->withInput();

    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}