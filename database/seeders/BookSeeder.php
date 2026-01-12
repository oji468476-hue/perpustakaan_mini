<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Laravel untuk Pemula',
            'author' => 'Rizki Anantama',
            'year' => 2023,
            'stock' => 5,
            'category' => 'Pemrograman',
        ]);

        Book::create([
            'title' => 'PHP & MySQL Dasar',
            'author' => 'Gunawan',
            'year' => 2022,
            'stock' => 3,
            'category' => 'Pemrograman',
        ]);

        Book::create([
            'title' => 'Basis Data Lanjut',
            'author' => 'Hartono',
            'year' => 2021,
            'stock' => 4,
            'category' => 'Database',
        ]);

        Book::create([
            'title' => 'Web Programming Modern',
            'author' => 'Suparto',
            'year' => 2024,
            'stock' => 2,
            'category' => 'Web',
        ]);
    }
}
