<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //manual insert
        // DB::table('books')->insert([
        //     [
        //         'title' => "OOP",
        //         'author' => 'rasel',
        //         'published_date' => "2025-10-28",
        //         'genre' => 'Programming'
        //     ],
        //     [
        //         'title' => "DSA",
        //         'author' => 'rasel',
        //         'published_date' => "2025-10-28",
        //         'genre' => 'Programming'
        //     ],
        //     [
        //         'title' => "PHP",
        //         'author' => 'rasel',
        //         'published_date' => "2025-10-28",
        //         'genre' => 'Programming'
        //     ]
        // ]);

        //insert with loop
        for ($i = 1; $i <= 10; $i++) {
            DB::table('books')->insert([
                'title' => "OOP".$i,
                'author' => 'rasel',
                'published_date' => "2025-10-28",
                'genre' => 'Programming'
            ]);
        }

    }
}
