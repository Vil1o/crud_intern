<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Action'],
            ['category_name' => 'Adventure'],
            ['category_name' => 'RPG (Role-Playing Game)'],
            ['category_name' => 'MMORPG'],
            ['category_name' => 'Strategy'],
            ['category_name' => 'Sports'],
            ['category_name' => 'Simulation'],
            ['category_name' => 'Shooter (FPS/TPS)'],
            ['category_name' => 'Racing'],
            ['category_name' => 'Fighting'],
            ['category_name' => 'Puzzle'],
            ['category_name' => 'Horror'],
            ['category_name' => 'Survival'],
            ['category_name' => 'Battle Royale'],
            ['category_name' => 'Sandbox'],
            ['category_name' => 'Platformer'],
            ['category_name' => 'Casual'],
            ['category_name' => 'Rhythm'],
            ['category_name' => 'Visual Novel'],
        ];

        foreach ($categories as $category) {
            // firstOrCreate akan mengecek: jika category_name sudah ada, abaikan. 
            // Jika belum ada, baru buat baru.
            Category::firstOrCreate($category);
        }
    }
}