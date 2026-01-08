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
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Tenta autenticar
        if (Auth::attempt(['email_institucional' => $credentials['login'], 'password' => $credentials['password']])) {
            
            $request->session()->regenerate();
            return redirect()->intended('/home'); // página após login
        }

        return back()->withErrors([
            'login' => 'Credenciais inválidas.',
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