<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfertasController;
use App\Http\Controllers\InteresseController;
use App\Http\Controllers\DetalhesController;

use App\Http\Controllers\Admin\OfertaAprovadaController;
use App\Http\Controllers\Admin\OfertaPublicadaController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;



// Rotas públicas (login e logout)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/cadastro', [UserController::class, 'create'])->name('usuarios.create');
Route::post('/cadastro', [UserController::class, 'store'])->name('usuarios.store');


Route::get('/teste-email', function () {
    Mail::raw('Teste SMTP PRODAM', function ($m) {
        $m->to('oliviabc@prefeitura.sp.gov.br')
          ->subject('Teste Laravel SMTP Interno');
    });

    return 'Email enviado';
});

// Rotas de verificação de e-mail
Route::get('/email/verify', function () {
    return view('auth.verify');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/home');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');


Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('password/reset', [ResetPasswordController::class, 'reset'])
    ->name('password.update');


Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    // Dashboard principal
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Gestão de Ofertas em Aprovação
    Route::get('/ofertas/analise', [OfertaAprovacaoController::class, 'index'])->name('ofertas.analise');
    Route::post('/ofertas/{oferta}/decisao', [OfertaAprovacaoController::class, 'decidir'])->name('ofertas.decisao');

    // Gestão de Ofertas Publicadas
    Route::get('/ofertas/publicadas', [OfertaPublicadaController::class, 'index'])->name('ofertas.publicadas');
    Route::get('/ofertas/{oferta}/termo-baixa', [OfertaPublicadaController::class, 'gerarTermo'])->name('ofertas.termo');

    // Gestão de Usuários
    Route::resource('usuarios', UsuarioController::class);
});

// Rotas protegidas (somente usuários autenticados)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/home', [HomeController::class, 'home'])->name('home');

    Route::get('/ofertas', [OfertasController::class, 'index'])->name('ofertas.index');
    Route::get('/ofertas/cadastro', [OfertasController::class, 'create'])->name('ofertas.create');
    Route::post('/ofertas', [OfertasController::class, 'store'])->name('ofertas.store');
    Route::post('/ofertas/{oferta}/tenho-interesse', [InteresseController::class, 'tenhoInteresse'])->name('ofertas.interesse');
    Route::get('/ofertas/{oferta}', [OfertasController::class, 'show'])->name('ofertas.show');

    Route::view('change_password', 'change_password')->name('showChangePassword');
    Route::post('change_password', [ChangePasswordController::class, 'change_password'])->name('change_password');
});

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function(){
    Route::get('/ofertas/pendentes', [OfertaAprovadaController::class, 'index'])->name('admin.ofertas.pendentes');
    Route::post('/ofertas/{ofertas}/aprovadas', [OfertaAprovadaController::class, 'update'])->name('admin.ofertas.aprovadas');

    Route::get('/ofertas/publicadas', [OfertaPublicadaController::class, 'index'])->name('admin.ofertas.publicadas');
    Route::post('/ofertas/{ofertas}', [OfertaPublicadaController::class, 'update'])->name('admin.ofertas.update');

    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});