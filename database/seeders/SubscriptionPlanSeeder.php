<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        SubscriptionPlan::insert([
            ['name' => 'Mensuel',     'price' => 100.00, 'duration_days' => 30,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Trimestriel', 'price' => 270.00, 'duration_days' => 90,  'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Annuel',      'price' => 900.00, 'duration_days' => 365, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
