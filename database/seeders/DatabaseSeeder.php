<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            "name"=> "Test",
            'username'=> "test",
            "email"=> "test@example.com",
        ]);

        $categories = [
            'Social',
            'Science',
            'Technology',
            'Health',
            'Sports',
            'Entertainment',
            'Gaming',
            'Others'
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
        
        //Post::factory(100)->create();
    }     
}
