<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Teknologi',
            'Pendidikan',
            'Novel',
            'Sejarah',
            'Komputer',
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate([
                'nama_kategori' => $category,
            ]);
        }
    }
}
