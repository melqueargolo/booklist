<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('index');


Route::get('/livros', function(){
    return view('books.index');
})->name('book.index');

Route::get('/livros/{id}', function($id){
    return view('books.show');
})->name('books.show');