<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\ResetsPasswords;
use App\Models\User;

class ResetPasswordController extends Controller
{
   /**
     * Exibir formulário para solicitar reset de senha
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Processar solicitação de reset de senha
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email_institucional' => 'required|email|max:255'
        ], [
            'email_insitucional.required' => 'O campo e-mail é obrigatório.',
            'email_institucional.email' => 'Digite um e-mail válido.'
        ]);

        $email = $request->email;

        // Verificar se a consignatária existe
        $users = User::where('email_institucional', $email)->first();

        if (!$users) {
            Log::warning('Tentativa de reset de senha para e-mail inexistente', [
                'email_institucional' => $email,
                'ip' => $request->ip()
            ]);

            // Por segurança, não informar se o e-mail existe ou não
            return back()->with('success', 'Se o e-mail estiver cadastrado em nosso sistema, você receberá um link para redefinir sua senha.');
        }

        // Verificar se a consignatária está ativa
        if (!$users->isAtivo()) {
            Log::warning('Tentativa de reset de senha para consignatária inativa', [
                'users_id' => $users->id,
                'email_institucional' => $email,
                'status' => $users->status,
                'ip' => $request->ip()
            ]);

            return back()->with('error', 'Esta conta não está ativa. Entre em contato com o suporte.');
        }

        try {
            // Gerar token único
            $token = Str::random(64);
            $expiresAt = Carbon::now()->addHours(24);

            // Salvar token no banco
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email_institucional' => $email],
                [
                    'email_institucional' => $email,
                    'token' => $token,
                    'created_at' => now()
                ]
            );

            // Enviar e-mail com link de reset
            Mail::send('emails.reset-password', [
                'users' => $users,
                'token' => $token,
                'expiresAt' => $expiresAt
            ], function ($message) use ($users) {
                $message->to($users->email, $users->razao_social)
                        ->subject('Redefinição de Senha - Portal Consignado');
            });

            Log::info('E-mail de reset de senha enviado', [
                'users_id' => $users->id,
                'email_institucional' => $email,
                'ip' => $request->ip()
            ]);

            return back()->with('success', 'Se o e-mail estiver cadastrado em nosso sistema, você receberá um link para redefinir sua senha.');

        } catch (\Exception $e) {
            Log::error('Erro ao enviar e-mail de reset de senha', [
                'users_id' => $users->id ?? null,
                'email_institucional' => $email,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);

            return back()->with('error', 'Erro ao enviar e-mail. Tente novamente ou entre em contato com o suporte.');
        }
    }

    /**
     * Exibir formulário para redefinir senha
     */
    public function showResetPassword(Request $request, $token)
    {
        // Verificar se o token é válido
        $resetRecord = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->where('created_at', '>', Carbon::now()->subHours(24))
            ->first();

        if (!$resetRecord) {
            Log::warning('Tentativa de acesso com token inválido ou expirado', [
                'token' => $token,
                'ip' => $request->ip()
            ]);

            return redirect()->route('login')->with('error', 'Link inválido ou expirado. Solicite um novo link de redefinição de senha.');
        }

        return view('auth.reset-password', compact('token'));
    }

    /**
     * Processar redefinição de senha
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email_institucional' => 'required|email_institucional',
            'senha' => 'required|string|min:8|confirmed',
            'senha_confirmation' => 'required|string|min:8'
        ], [
            'token.required' => 'Token inválido.',
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Digite um e-mail válido.',
            'senha.required' => 'O campo senha é obrigatório.',
            'senha.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'senha.confirmed' => 'As senhas não coincidem.',
            'senha_confirmation.required' => 'Confirme sua senha.'
        ]);

        $token = $request->token;
        $email = $request->email;
        $senha = $request->senha;

        // Verificar se o token é válido
        $resetRecord = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->where('email_institucional', $email)
            ->where('created_at', '>', Carbon::now()->subHours(24))
            ->first();

        if (!$resetRecord) {
            Log::warning('Tentativa de reset de senha com token inválido', [
                'token' => $token,
                'email_institucional' => $email,
                'ip' => $request->ip()
            ]);

            return back()->withErrors(['email_institucional' => 'Token inválido ou expirado. Solicite um novo link de redefinição de senha.']);
        }

        // Buscar consignatária
        $users = Consignataria::where('email_institucional', $email)->first();

        if (!$users) {
            Log::warning('Tentativa de reset de senha para consignatária inexistente', [
                'email_institucional' => $email,
                'ip' => $request->ip()
            ]);

            return back()->withErrors(['email_institucional' => 'E-mail não encontrado.']);
        }

        try {
            // Atualizar senha
            $users->update(['senha' => $senha]);

            // Remover token usado
            DB::table('password_reset_tokens')
                ->where('token', $token)
                ->delete();

            Log::info('Senha redefinida com sucesso', [
                'users_id' => $users->id,
                'email_institucional' => $email,
                'ip' => $request->ip()
            ]);

            // Enviar e-mail de confirmação
            Mail::send('emails.password-changed', [
                'users' => $users
            ], function ($message) use ($users) {
                $message->to($users->email, $users->razao_social)
                        ->subject('Senha Alterada - Portal Consignado');
            });

            return redirect()->route('login')->with('success', 'Senha redefinida com sucesso! Você já pode fazer login com sua nova senha.');

        } catch (\Exception $e) {
            Log::error('Erro ao redefinir senha', [
                'users_id' => $users->id,
                'email_institucional' => $email,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);

            return back()->withErrors(['email_institucional' => 'Erro ao redefinir senha. Tente novamente.']);
        }
    }
}
