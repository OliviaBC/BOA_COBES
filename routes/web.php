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
use App\Http\Controllers\Admin\AdminController;



// Rotas públicas (login e logout)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/cadastro', [UserController::class, 'create'])->name('usuarios.create');
Route::post('/cadastro', [UserController::class, 'store'])->name('usuarios.store');


// 1. Tela de "Esqueci a senha"
Route::get('password/reset', [ForgotPasswordController::class, 'showForgotPassword'])->name('password.request');

// 2. Envio do e-mail (que vai para o Log/PRODAM)
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// 3. Tela do Card Bonitinho (Link do e-mail/log)
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetPassword'])->name('password.reset');

// 4. Salvar a nova senha (Onde dava o erro)
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');


//Route::middleware(['auth', 'checkadmin'])->prefix('admin')->as('admin.')->group(function () {
    // Dashboard principal
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Gestão de Ofertas em Aprovação
    Route::get('/ofertas/aprovacao', [OfertaAprovadaController::class, 'index'])->name('ofertas.aprovacao');
    Route::post('/ofertas/{oferta}/decisao', [OfertaAprovadaController::class, 'decidir'])->name('ofertas.decisao');

    // Gestão de Ofertas Publicadas
    Route::get('/ofertas/publicadas', [OfertaPublicadaController::class, 'index'])->name('ofertas.publicadas');
    Route::get('/ofertas/{oferta}/termo-baixa', [OfertaPublicadaController::class, 'gerarTermo'])->name('ofertas.termo');

    // Gestão de Usuários
    Route::resource('usuarios', UserController::class);
//});

// Rotas protegidas (somente usuários autenticados)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'home'])->name('home');

    Route::get('/ofertas', [OfertasController::class, 'index'])->name('ofertas.index');
    Route::get('/ofertas/cadastro', [OfertasController::class, 'create'])->name('ofertas.create');
    Route::post('/ofertas', [OfertasController::class, 'store'])->name('ofertas.store');
    Route::post('/ofertas/{oferta}/tenho-interesse', [InteresseController::class, 'tenhoInteresse'])->name('ofertas.interesse');
    Route::get('/ofertas/{oferta}', [OfertasController::class, 'show'])->name('ofertas.show');

    Route::post('/interesse/store/{ofertaId}', [InteresseController::class, 'store'])->name('interesse.store');
    Route::get('/interesse/recibo-retirada/{id}', [InteresseController::class, 'emitirReciboRetirada'])->name('recibo.retirada');
    Route::get('/interesse/recibo-cancelamento/{id}', [InteresseController::class, 'emitirReciboCancelamento'])->name('recibo.cancelamento');
    Route::post('/interesse/registrar/{id}', [InteresseController::class, 'registrar'])->name('interesse.registrar');
});

//Route::middleware(['auth','role:admin'])->prefix('admin')->group(function(){
    Route::get('/ofertas/pendentes', [OfertaAprovadaController::class, 'index'])->name('admin.ofertas.pendentes');
    Route::post('/ofertas/{ofertas}/aprovadas', [OfertaAprovadaController::class, 'update'])->name('admin.ofertas.aprovadas');

    Route::get('/ofertas/publicadas', [OfertaPublicadaController::class, 'index'])->name('admin.ofertas.publicadas');
    Route::post('/ofertas/{ofertas}', [OfertaPublicadaController::class, 'update'])->name('admin.ofertas.update');


    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
//});

