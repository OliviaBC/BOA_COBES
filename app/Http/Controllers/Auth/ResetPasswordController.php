<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    // 1. Mostra a tela de esqueci minha senha
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // 2. Mostra a tela do CARD bonitinho (o link do LOG cai aqui)
    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email_institucional'=> $request->email_institucional
        ]);
    }

    public function reset(Request $request)
    {
      $request->validate([
        'token' => 'required',
        'email_institucional' => 'required|email', 
        'password' => 'required|confirmed|min:8',
    ], [
        'password.confirmed' => 'As senhas não coincidem.',
        'password.min' => 'A senha deve ter pelo menos 8 caracteres.'
    ]);

    $user = User::where('email_institucional', $request->email_institucional)->first();

    if (!$user) {
        return back()->withErrors(['email_institucional' => 'E-mail não cadastrado.']);
    }

   // Salva a nova senha
    $user->password = Hash::make($request->password);
    $user->save(); 

    // Limpa o token da tabela (tabela padrão costuma usar a coluna 'email')
    DB::table('password_resets')->where('email', $request->email_institucional)->delete();

    // Redireciona para o LOGIN com a mensagem para o pop-up
    return redirect()->route('login')->with('success', 'Senha definida com sucesso! Por favor, faça seu login.');
}
}