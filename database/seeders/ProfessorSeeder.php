<?php

namespace Database\Seeders;

use App\Models\Professor;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProfessorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'professor')->first();
        if ($user) {
            Professor::create([
                'user_id'          => $user->id,
                'bio'              => 'Professeur expérimenté en développement web.',
                'speciality'       => 'Développement Web',
                'taux_commission'  => 75.00,
                'total_revenue'    => 0,
                'is_verified'      => true,
            ]);
        }
    }
}
