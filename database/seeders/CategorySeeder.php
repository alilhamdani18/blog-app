<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()->create([
            'name' => 'Technology',
            'theme' => 'bg-blue-600',
            'description' => 'Posts related to technology advancements and news.',
        ]);
        Category::factory()->create([
            'name' => 'Health',
            'theme' => 'bg-green-600',
            'description' => 'Posts about health tips, medical news, and wellness.',
        ]);
        Category::factory()->create([
            'name' => 'Travel',
            'theme' => 'bg-orange-600',
            'description' => 'Posts sharing travel experiences and destination guides.',
        ]);
    }
}
