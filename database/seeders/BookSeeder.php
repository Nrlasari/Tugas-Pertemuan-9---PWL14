<?php
namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    use WithoutModelEvents;
    public function run(): void
    {
        $books = [
            ['title' => 'Enola Holmes', 'author' => 'Nancy Springer', 'year_publish' => 2006, 'publisher' => 'Wednesday Books', 'city' => 'New York', 'quantity' => 5, 'cover' => 'default.jpg', 'bookshelf_id' => 1, 'category_id' => 1],
            ['title' => 'Knives Out Mystery', 'author' => 'Ana Reyes', 'year_publish' => 2020, 'publisher' => 'Mystery House', 'city' => 'Los Angeles', 'quantity' => 3, 'cover' => 'default.jpg', 'bookshelf_id' => 2, 'category_id' => 2],
            ['title' => 'The Maze Runner', 'author' => 'James Dashner', 'year_publish' => 2009, 'publisher' => 'Delacorte Press', 'city' => 'New York', 'quantity' => 7, 'cover' => 'default.jpg', 'bookshelf_id' => 3, 'category_id' => 3],
        ];
        foreach ($books as $book) {
            DB::table('books')->insert($book);
        }
    }
}
