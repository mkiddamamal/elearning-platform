<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Professor;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $professor = Professor::first();
        $category  = Category::first();

        if ($professor && $category) {
            Course::create([
                'professor_id'   => $professor->id,
                'category_id'    => $category->id,
                'title'          => 'Introduction au développement Laravel',
                'description' => 'Apprenez Laravel de zéro jusqu\'à un niveau avancé.',
                'price'          => 0,
                'is_downloadable'=> true,
                'download_price' => 150.00,
                'status'         => 'approved',
            ]);
        }
    }
}
