<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    /**
     * Exibir página de login para administradores
     */

    public function index() {
    $dados = [
        'totalUsuarios' => \App\Models\User::count(),
        'ofertasPendentes' => \App\Models\Oferta::where('status', 'em_analise')->count(),
        'ofertasDisponiveis' => \App\Models\Oferta::where('status', 'disponivel')->count(),
        'ofertasExpiradas' => \App\Models\Oferta::where('data_expiracao', '<', now())->count(),
    ];

        return view('admin.dashboard', $dados);
    }

    public function showLogin()
    {
        // Se já estiver logado como admin, redirecionar para o dashboard
        if (session('admin_id')) {
            return redirect()->route('admin.dashboard')->with([
                'info' => 'Você já está logado no sistema administrativo.'
            ]);
        }

        return view('admin.login');
    }

    /**
     * Processar login de administrador
     */
    public function login(Request $request)
    {
        // Validar dados de entrada
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8'
        ], [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Digite um e-mail válido.',
            'password.required' => 'O campo senha é obrigatório.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.'
        ]);

        $email = $request->email;
        $password = $request->password;

        // Log da tentativa de login
        Log::info('Tentativa de login administrativo', [
            'email' => $email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        try {
            // Buscar usuário administrador
            $user = User::where('email', $email)
                       ->whereIn('role', ['admin', 'super_admin'])
                       ->first();

            // Verificar se o usuário existe
            if (!$user) {
                Log::warning('Tentativa de login administrativo com e-mail inválido', [
                    'email' => $email,
                    'ip' => $request->ip()
                ]);

                return back()->withInput($request->except('password'))->withErrors([
                    'email' => 'Credenciais inválidas. Verifique seu e-mail e senha.'
                ]);
            }

            // Verificar se o usuário está ativo
            if (!$user->isAtivo()) {
                Log::warning('Tentativa de login com usuário inativo', [
                    'user_id' => $user->id,
                    'email' => $email,
                    'ip' => $request->ip()
                ]);

                return back()->withInput($request->except('password'))->withErrors([
                    'email' => 'Sua conta está inativa. Entre em contato com o administrador.'
                ]);
            }

            // Verificar se a senha está correta
            if (!Hash::check($password, $user->password)) {
                Log::warning('Tentativa de login administrativo com senha incorreta', [
                    'user_id' => $user->id,
                    'email' => $email,
                    'ip' => $request->ip()
                ]);

                return back()->withInput($request->except('password'))->withErrors([
                    'email' => 'Credenciais inválidas. Verifique seu e-mail e senha.'
                ]);
            }

            // Login bem-sucedido
            Log::info('Login administrativo realizado com sucesso', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'ip' => $request->ip()
            ]);

            // Atualizar último login
            $user->update(['last_login_at' => now()]);

            // Armazenar dados da sessão
            session([
                'admin_id' => $user->id,
                'admin_name' => $user->name,
                'admin_email' => $user->email,
                'admin_role' => $user->role,
                'admin_logged_in_at' => now()
            ]);

            // Redirecionar para dashboard
            return redirect()->route('admin.dashboard')->with([
                'success' => 'Login realizado com sucesso! Bem-vindo(a), ' . $user->name
            ]);

        } catch (\Exception $e) {
            Log::error('Erro durante o login administrativo', [
                'error' => $e->getMessage(),
                'email' => $email,
                'ip' => $request->ip()
            ]);

            return back()->withInput($request->except('password'))->withErrors([
                'email' => 'Erro interno do sistema. Tente novamente.'
            ]);
        }
    }

        public function gerenciarOfertas()
    {
        // O administrador vê TUDO para poder editar ou reativar
        $ofertas = Oferta::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.ofertas.index', compact('ofertas'));
    }

    /**
     * Fazer logout de administrador
     */
    public function logout(Request $request)
    {
        $adminId = session('admin_id');

        Log::info('Logout administrativo realizado', [
            'admin_id' => $adminId,
            'ip' => $request->ip()
        ]);

        // Limpar sessão
        $request->session()->flush();

        return redirect()->route('admin.login')->with([
            'success' => 'Logout realizado com sucesso!'
        ]);
    }

    /**
     * Verificar se está logado como administrador
     */
    public function checkAuth()
    {
        if (session('admin_id')) {
            return response()->json([
                'authenticated' => true,
                'admin' => [
                    'id' => session('admin_id'),
                    'name' => session('admin_name'),
                    'email' => session('admin_email'),
                    'role' => session('admin_role')
                ]
            ]);
        }

        return response()->json([
            'authenticated' => false
        ]);
    }
}