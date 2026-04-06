<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    use WithoutModelEvents;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
        'Teknik Sipil',
        'Teknik Industri',
        'Teknik Informatika',
    ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'category' => $category,
            ]);
        }
    }
}
