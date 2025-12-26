<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OfertasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



// Rotas públicas (login e logout)
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/cadastro', [UserController::class, 'create'])->name('usuarios.create');
Route::post('/cadastro', [UserController::class, 'store'])->name('usuarios.store');

// Rotas protegidas (somente usuários autenticados)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'home'])->name('home');
    Route::get('/ofertas', [OfertasController::class, 'index'])->name('ofertas.index');
    Route::get('/ofertas/{id}', [OfertasController::class, 'show'])->name('ofertas.show');
    Route::get('/ofertas/cadastro', [OfertasController::class, 'create'])->name('ofertas.create');
    Route::post('/ofertas', [OfertasController::class, 'store'])->name('ofertas.store');
    Route::post('/ofertas/{oferta}/tenho-interesse', [InterestController::class, 'store'])->name('offers.interesse');


});