<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Exibe o formulário de login
    public function showLoginForm()
    {
        return view('login'); // sua view Blade
    }

    // Processa o login
    public function login(Request $request)
    {
       /* $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Tenta autenticar
        if (Auth::attempt(['email_institucional' => $credentials['login'], 'password' => $credentials['password']])) {
            
            $request->session()->regenerate();

            // 3. Redirecionamento Inteligente:
            // Se for admin, vai para o dashboard. Se for user, vai para a home.
            if (Auth::user()->perfil === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended('/home');
            }

        return back()->withErrors([
            'login' => 'Credenciais inválidas.',
        ]);*/

            $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

            // Tente logar com 'email_institucional' que é o que você definiu no Seeder
            $attempt = Auth::attempt([
                'email_institucional' => $request->login, 
                'password' => $request->password
            ]);

            if ($attempt) {
                $request->session()->regenerate();
                
                // Verifica se é admin conforme a sua estrutura
                if (Auth::user()->perfil === 'admin') {
                    return redirect()->route('admin.dashboard');
                }
                return redirect()->intended('/home');
            }

            // Se falhar, vamos ver o que foi tentado (apenas para teste)
            return back()->withErrors([
                'login' => 'Tentativa falhou para: ' . $request->login,
            ]);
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