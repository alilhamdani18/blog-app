<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Siti Umamah',
            'email' => 'umamahs8@gmail.com',
            'password' => 'Umamahs8123',
        ]);
        User::factory()->create([
            'name' => 'Alil Hamdani',
            'email' => 'alilhamdani@gmail.com',
            'password' => 'Umamahs8123',
        ]);

       


        Post::factory(5)->create();
    }
}
