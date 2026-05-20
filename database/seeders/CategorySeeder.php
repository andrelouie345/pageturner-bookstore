<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiction', 'description' => 'Fictional stories and novels'],
            ['name' => 'Non-Fiction', 'description' => 'Real stories and educational content'],
            ['name' => 'Science Fiction', 'description' => 'Futuristic and sci-fi books'],
            ['name' => 'Mystery', 'description' => 'Mystery and thriller novels'],
            ['name' => 'Romance', 'description' => 'Love stories and romantic novels'],
            ['name' => 'Biography', 'description' => 'Life stories of notable people'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'slug' => Str::slug($category['name']),
                ]
            );
        }
    }
}
