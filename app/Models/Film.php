<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    private $films = [
        [
            'title' => 'Pulang',
            'description' => 'one annusanski',
            'price' => 40000, 
            'stock' => 15,
            'cover_film' => 'pulang.jpg',
            'gendre_id' => 1,
            'sutradara_id' => 1
        ],
        [
            'title' => 'Pergi',
            'description' => 'who iam i',
            'price' => 35000, 
            'stock' => 10,
            'cover_film' => 'pergi.jpg',
            'gendre_id' => 2,
            'sutradara_id' => 2
        ],
        [
            'title' => 'Tetap',
            'description' => 'one for all',
            'price' => 20000, 
            'stock' => 5,
            'cover_film' => 'tetap.jpg',
            'gendre_id' => 3,
            'sutradara_id' => 3
        ],
        [
            'title' => 'Hidup',
            'description' => 'kimetsu no yaiba',
            'price' => 55000, 
            'stock' => 55,
            'cover_film' => 'anime.jpg',
            'gendre_id' => 4,
            'sutradara_id' => 4
        ],
    ];
    public function getFilms(){
        return $this->films;
    }
}
