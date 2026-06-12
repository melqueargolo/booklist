<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'genre_id',
        'published_year',
        'description',
        'cover',
    ];
    public function genre()
    {
        return $this->belongsTo(Genre::class); // um livro pertence a um gênero
    }
}