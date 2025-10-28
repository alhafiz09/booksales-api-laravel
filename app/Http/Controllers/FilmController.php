<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(){
        $data = new Film();
        $films = $data->getFilms();

        return view('films', ['films' => $films]);
    }
}
