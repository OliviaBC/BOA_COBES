<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller
{
    /**
     * Exibe a tela de "Esqueceu a Senha" personalizada
     */
    public function showForgotPassword() 
    {
        return view('auth.forgot-password');
    }

    /**
     * Lógica para validar e-mail e enviar link
     */
    public function sendResetLinkEmail(Request $request)
    {

       $request->validate(['email_institucional' => 'required|email']);

    $user = User::where('email_institucional', $request->email_institucional)->first();

    if ($user) {
        $token = \Password::createToken($user);
        
        // O LOG PRECISA VIR ANTES DO RETURN
        \Log::info("Link de REDEFINIÇÃO: " . route('password.reset', [
            'token' => $token, 
            'email' => $user->email_institucional
        ]));

        return back()->with('success', 'Verifique sua caixa de entrada. Enviamos um link de recuperação para o seu e-mail.   
        Se não encontrar, verifique a pasta de Spam');
    }

    return back()->withErrors(['email_institucional' => 'E-mail não encontrado.']);
}
}