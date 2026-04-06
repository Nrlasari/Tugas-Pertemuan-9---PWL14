<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;   
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    use WithoutModelEvents;

    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $counter = 1;

        for ($angkatan = 21; $angkatan <= 25; $angkatan++) {
            for ($urutan = 1; $urutan <= 10; $urutan++) {
                $npm = '55201' . str_pad($angkatan, 2, '0', STR_PAD_LEFT) . str_pad($urutan, 3, '0', STR_PAD_LEFT);

                DB::table('users')->insert([
                    'npm'               => $npm,
                    'username'          => $faker->userName,
                    'first_name'        => $faker->firstName,
                    'last_name'         => $faker->lastName,
                    'email'             => $faker->unique()->safeEmail,
                    'email_verified_at' => now(),
                    'password'          => Hash::make('password'),
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);

                $counter++;
            }
        }
    }
}
