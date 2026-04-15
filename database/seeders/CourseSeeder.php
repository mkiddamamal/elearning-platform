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
    'professor_id' => 1,
    'category_id' => 1,
    'title' => 'Introduction au développement Laravel',
    'description' => 'Apprenez Laravel de zéro...',
    'price' => 0,
    'status' => 'approved',
    // SUPPRIMEZ is_downloadable et download_price d'ici !
]);
        }
    }
}
