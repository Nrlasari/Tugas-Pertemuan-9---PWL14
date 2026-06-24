<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookshelfCategorySeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Fantasy',
            'Mystery',
            'Thriller',
            'Romance',
            'Science Fiction',
            'Detective',
            'Self Improvement',
            'Historical Fiction',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::table('books')->truncate();
        DB::table('bookshelves')->truncate();
        DB::table('categories')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        foreach ($genres as $i => $g) {

            DB::table('bookshelves')->insert([
                'code' => 'RAK-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'name' => 'Rak ' . $g,
            ]);

            DB::table('categories')->insert([
                'category' => $g,
            ]);
        }
    }
}