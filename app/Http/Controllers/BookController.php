<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        //lazy loading, ou seja, quando eu quero exibir o nome do gênero de cada livro, ele faz uma query para cada livro para buscar o nome do gênero, com o eager loading ele já carrega os gêneros junto com os livros, evitando esse problema

        //eager loading para evitar o problema de N+1 queries, ou seja, quando eu quero exibir o nome do gênero de cada livro, ele faz uma query para cada livro para buscar o nome do gênero, com o eager loading ele já carrega os gêneros junto com os livros, evitando esse problema
        $books = Book::with('genre')->orderBy('title')->paginate(5);

        return view('books.index', [
            'books' =>  $books,
        ]);
    }

    public function show(Book $book)
    {
        //$book = Book::findOrFail($book); 
        //com o route model binding, não preciso mais disso, o proprio laravel já faz isso pra mim, basta colocar o nome do parametro igual ao nome da variável que eu quero receber, e o tipo da variável como o modelo que eu quero receber, ai ele já faz a busca no banco de dados e me retorna o livro correspondente ao id que eu passei na url, se não encontrar ele já retorna um erro 404 automaticamente

        $book->loadMissing('genre'); // para garantir que o gênero esteja carregado, caso contrário, se eu tentar acessar $book->genre->name e o gênero não estiver carregado, vai dar um erro de propriedade indefinida, com o loadMissing ele só carrega o gênero se ele ainda não estiver carregado, evitando fazer uma query desnecessária caso o gênero já esteja carregado    

        return view('books.show', [
            'book' => $book,
        ]);
    }

    public function create()
    {
        $genres = Genre::all();

        return view('books.create', [
            'genres' => $genres,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'genre_id' => 'required|exists:genres,id',
            'published_year' => 'required',
            'description' => 'nullable',
            'cover' => 'required|image', // validação para a capa do livro, permitindo apenas arquivos de imagem e limitando o tamanho máximo para 2MB
        ]);

        if ($request->hasFile('cover') && $request->file('cover')->isValid()) { // verifica se o arquivo foi enviado e é válido
            $validated['cover'] = $request->file('cover')->store(); // armazena a imagem na pasta 'covers' dentro do diretório de armazenamento público e salva o caminho no banco de dados
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Livro adicionado com sucesso!');
    }

    public function edit(Book $book)
    {
        $genres = Genre::all();

        return view('books.edit', [
            'book' => $book,
            'genres' => $genres,
        ]);
    }

    public function update(Book $book, Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'genre_id' => 'required|exists:genres,id',
            'published_year' => 'required',
            'description' => 'nullable',
            'cover' => 'image|nullable', // validação para a capa do livro, permitindo apenas arquivos de imagem e limitando o tamanho máximo para 2MB, agora a capa é opcional no update, ou seja, o usuário pode escolher não enviar uma nova capa e manter a capa atual
        ]);

        if ($request->hasFile('cover') && $request->file('cover')->isValid()) {
            if ($book->cover) {
                Storage::delete($book->cover);
            }
            $validated['cover'] = $request->file('cover')->store();
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Livro editado com sucesso!');
    }

    public function destroy(Book $book)
    {
        // if ($book->cover) {
        //     Storage::delete($book->cover);
        // }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Livro deletado com sucesso!');
    }
}
