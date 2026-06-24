<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookshelfSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $shelves = [
            ['code' => 'RAK-A', 'name' => 'Rak Teknik Sipil'],
            ['code' => 'RAK-B', 'name' => 'Rak Teknik Industri'],
            ['code' => 'RAK-C', 'name' => 'Rak Teknik Informatika'],
            ['code' => 'RAK-D', 'name' => 'Rak Umum'],
            ['code' => 'RAK-E', 'name' => 'Rak Referensi'],
        ];

        foreach ($shelves as $shelf) {
            DB::table('bookshelves')->insert($shelf);
        }
    }
}