<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        // eager load author to avoid N+1
        $books = Book::with('author')->orderBy('created_at', 'desc')->get();
        return view('books.index', compact('books'));
    }
}
