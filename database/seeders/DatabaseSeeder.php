<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        for ($i = 1; $i <= 20; $i++) {

            Book::create([
                'title' => 'Livro ' . $i,
                'author' => 'Autor ' . $i,
                'genre' => 'Ficção',
                'published_year' => rand(1990, 2025)
            ]);
        }
    }
}
