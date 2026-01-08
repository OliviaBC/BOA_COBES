<?php

namespace App\Http\Controllers;
use App\Models\Oferta;
use App\Models\Categoria;

use Illuminate\Http\Request;


class HomeController extends Controller
{
    public function home(Request $request)
    {

        return view('home');
    }
}
