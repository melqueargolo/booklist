<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::paginate(5);

        return view('books.index', [
            'books' =>  $books,
        ]);
    }

    public function show(Book $book)
    {
        //$book = Book::findOrFail($book); 
        //com o route model binding, não preciso mais disso, o proprio laravel já faz isso pra mim, basta colocar o nome do parametro igual ao nome da variável que eu quero receber, e o tipo da variável como o modelo que eu quero receber, ai ele já faz a busca no banco de dados e me retorna o livro correspondente ao id que eu passei na url, se não encontrar ele já retorna um erro 404 automaticamente

        return view('books.show', [
            'book' => $book,
        ]);
    }
}
