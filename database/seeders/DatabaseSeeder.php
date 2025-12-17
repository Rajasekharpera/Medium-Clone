<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Make sure at least one user exists
        if (User::count() === 0) {
            User::factory()->create([
                'id' => 1,
                'name' => 'Pera Rajasekhar',
                'username'=>'testuser',
                'email' => 'rajupera945@gmail.com',
                'password' => bcrypt('password'),
            ]);
        }

        // Create categories if not exist
        $categories = ['Technology', 'Health', 'Science', 'Sports', 'Politics', 'Entertainment'];
        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category]);
        }

        // Make sure categories exist before creating posts
        if (Category::count() > 0) {
            //Post::factory(100)->create();
        }
    }
}
