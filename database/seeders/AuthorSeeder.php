<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            ['name' => 'Haruki Murakami', 'bio' => 'Japanese writer known for magical realism.', 'birthdate' => '1949-01-12'],
            ['name' => 'Pramoedya Ananta Toer', 'bio' => 'Indonesian author and novelist.', 'birthdate' => '1925-02-06'],
            ['name' => 'Jane Austen', 'bio' => 'English novelist known for romantic fiction.', 'birthdate' => '1775-12-16'],
            ['name' => 'Gabriel García Márquez', 'bio' => 'Colombian novelist, Nobel laureate.', 'birthdate' => '1927-03-06'],
            ['name' => 'Tere Liye', 'bio' => 'Contemporary Indonesian author.', 'birthdate' => '1979-01-26'],
        ];

        foreach ($authors as $a) {
            DB::table('authors')->insert(array_merge($a, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
