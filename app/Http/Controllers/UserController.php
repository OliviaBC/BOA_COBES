<?php
    
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{

    // Lista de Usuários (Sequência: Secretaria, Unidade, Nome, Perfil)
    public function index(Request $request)
    {
        $query = User::query();

        // Filtro por secretaria conforme solicitado
        if ($request->filled('secretaria')) {
            $query->where('secretaria', $request->secretaria);
        }

        $usuarios = $query->orderBy('nome_completo')->paginate(15);

        return view('admin.usuarios.index', compact('usuarios'));
    }


    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
       $validator = Validator::make($request->all(), [
        'nome_completo'       => 'required|string|max:255',
        'email_institucional' => 'required|string|email|unique:users,email_institucional',
        'rf'                  => 'required|string',
        'login'               => 'required|string|unique:users,login',
        'secretaria'          => 'required|string',
        'unidade'             => 'required|string',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // 2. Criar o usuário com senha aleatória (Seguindo a instrução)
    $user = User::create([
        'nome_completo'       => $request->nome_completo,
        'email_institucional' => $request->email_institucional,
        'rf'                  => $request->rf,
        'login'               => $request->login,
        'secretaria'          => $request->secretaria,
        'unidade'             => $request->unidade,
        'password'            => Hash::make(Str::random(24)), // Senha temporária
    ]);

        $token = Password::createToken($user);
        \Log::info("DEBUG E-MAIL: Link de senha gerado para " . $user->email_institucional);
        \Log::info(url('password/reset/'.$token.'?email='.urlencode($user->email_institucional)));

        // 3. Tenta o envio normal (SMTP ou Log do sistema)
        $user->sendPasswordResetNotification($token);

            // 👇 loga o usuário
        Auth::login($user);

            // 👇 envia o e-mail de confirmação
        $user->sendEmailVerificationNotification();
           

        return redirect('/')
            ->with('success', 'Cadastro realizado! Verifique seu e-mail.');
        }

        public function destroy(User $usuario)
        {
            $usuario->delete();
            return back()->with('success', 'Usuário removido.');
        }
}
