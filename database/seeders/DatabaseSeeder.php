<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            ProfessorSeeder::class,
            StudentSeeder::class,
            CategorySeeder::class,
            SubscriptionPlanSeeder::class,
            CourseSeeder::class,
        ]);
    }
}
