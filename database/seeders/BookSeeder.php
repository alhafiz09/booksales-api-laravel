<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['author_name' => 'Haruki Murakami', 'title' => 'Kafka on the Shore', 'description' => 'A surreal novel.', 'published_at' => '2002-09-12', 'price' => 120.00],
            ['author_name' => 'Pramoedya Ananta Toer', 'title' => 'Bumi Manusia', 'description' => 'Part of the Buru quartet.', 'published_at' => '1980-01-01', 'price' => 75.50],
            ['author_name' => 'Jane Austen', 'title' => 'Pride and Prejudice', 'description' => 'Classic romantic novel.', 'published_at' => '1813-01-28', 'price' => 50.00],
            ['author_name' => 'Gabriel García Márquez', 'title' => 'One Hundred Years of Solitude', 'description' => 'Magical realism masterpiece.', 'published_at' => '1967-05-30', 'price' => 150.00],
            ['author_name' => 'Tere Liye', 'title' => 'Hujan', 'description' => 'Popular Indonesian novel.', 'published_at' => '2010-01-01', 'price' => 60.00],
        ];

        foreach ($books as $b) {
            $author = DB::table('authors')->where('name', $b['author_name'])->first();
            if ($author) {
                DB::table('books')->insert([
                    'author_id' => $author->id,
                    'title' => $b['title'],
                    'description' => $b['description'],
                    'published_at' => $b['published_at'],
                    'price' => $b['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
