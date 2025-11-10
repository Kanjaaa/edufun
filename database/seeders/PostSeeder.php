<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use Faker\Factory as Faker;


class PostSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        Post::create([
            'title' => "Human and Computer Interaction",
            'content' => $faker->paragraph(8),
            'image' => "https://picsum.photos/seed/hci/600/400",
            'writer_id' => 1,
            'category_id' => 1,
        ]);

        Post::create([
            'title' => "User Experience (UX) Design",
            'content' => $faker->paragraph(8),
            'image' => "https://picsum.photos/seed/ux/600/400",
            'writer_id' => 1,
            'category_id' => 1,
        ]);

        Post::create([
            'title' => "Software Development Life Cycle (SDLC)",
            'content' => $faker->paragraph(8),
            'image' => "https://picsum.photos/seed/sdlc/600/400",
            'writer_id' => 2,
            'category_id' => 2,
        ]);

        Post::create([
            'title' => "Agile & Scrum",
            'content' => $faker->paragraph(8),
            'image' => "https://picsum.photos/seed/agile/600/400",
            'writer_id' => 2,
            'category_id' => 2,
        ]);

        Post::create([
            'title' => "Clean Code Principles",
            'content' => $faker->paragraph(8),
            'image' => "https://picsum.photos/seed/clean/600/400",
            'writer_id' => 3,
            'category_id' => 2,
        ]);

        Post::create([
            'title' => "Object Oriented Programming (OOP)",
            'content' => $faker->paragraph(8),
            'image' => "https://picsum.photos/seed/oop/600/400",
            'writer_id' => 3,
            'category_id' => 2,
        ]);
    }
}
