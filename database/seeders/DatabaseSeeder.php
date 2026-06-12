<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Kebijakan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Teknologi', 'description' => 'Buku tentang komputer, pemrograman, dan teknologi informasi.'],
            ['name' => 'Pendidikan', 'description' => 'Buku pendukung pembelajaran dan pendidikan umum.'],
            ['name' => 'Novel', 'description' => 'Buku cerita fiksi dan sastra.'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }

        Kebijakan::firstOrCreate([
            'max_borrow_days' => 7,
            'max_books' => 3,
            'fine_per_day' => 1000,
        ]);
    }
}
