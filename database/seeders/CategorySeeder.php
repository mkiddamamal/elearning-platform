<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Développement Web', 'Développement Mobile', 'Data Science',
            'Intelligence Artificielle', 'Cybersécurité', 'Design UI/UX',
            'Marketing Digital', 'Langues', 'Mathématiques',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name'        => $name,
                'slug'        => Str::slug($name),
                'description' => "Cours de $name",
                'icon'        => null,
            ]);
        }
    }
}
