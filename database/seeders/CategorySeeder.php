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
        $categories = [
            [
                'name' => 'Makanan Utama',
                'slug' => 'makanan-utama'
            ],
            [
                'name' => 'Jajanan',
                'slug' => 'jajanan'
            ],
            [
                'name' => 'Minuman',
                'slug' => 'minuman'
            ],
            [
                'name' => 'Sambal',
                'slug' => 'sambal'
            ],
            [
                'name' => 'Kue',
                'slug' => 'kue'
            ]
        ];
        
        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
