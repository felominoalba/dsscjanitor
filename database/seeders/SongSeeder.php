<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Song;

class SongSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (range(1, 10) as $i) {
            Song::create([
                'title' => fake()->title,
                'genre' => \App\Enums\SongGenre::Pop,
                'author' => 1,
            ]);
        }
    }
}
