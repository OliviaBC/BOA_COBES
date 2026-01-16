<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Categoria;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $categorias = Categoria::orderBy('nome', 'asc')->get();
            
            // Se o status for dinâmico no banco:
            // $status_list = Status::all();
            
            $view->with('categorias', $categorias);
        });

      
    }
}
