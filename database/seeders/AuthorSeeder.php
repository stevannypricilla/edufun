<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('authors')->insert([
            [
                'name' => 'Stevanny Pricilla',
                'bio' => 'Mahasiswa Software Engineering yang suka belajar Data Science dan menulis artikel edukatif.'
            ],
            [
                'name' => 'Jayden L.',
                'bio' => 'Network Security enthusiast yang fokus pada enkripsi dan keamanan sistem informasi.'
            ],
        ]);
    }
}
