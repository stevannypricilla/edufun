<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $categories = ['Data Science', 'Network Security'];

        for ($i = 1; $i <= 10; $i++) {
            DB::table('articles')->insert([
                'title' => $faker->sentence(4),
                'category' => $faker->randomElement($categories),
                'summary' => $faker->paragraph(2),
                'content' => $faker->paragraph(5),
                'author_id' => $faker->numberBetween(1, 2),
                'date' => $faker->date(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
