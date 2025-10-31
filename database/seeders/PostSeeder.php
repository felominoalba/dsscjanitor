<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 10) as $i) {
            Post::create([
                'title' => fake()->title,
                'content' => fake()->text,
                'type' => 'memo',
                'is_exclusive' => $i % 2 == 0 ? true : false,
                'creator_id' => 1,
            ]);
        }
    }
}
