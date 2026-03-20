<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'student')->first();
        if ($user) {
            Student::create([
                'user_id'      => $user->id,
                'niveau'       => 'débutant',
                'score_moyen'  => 0,
            ]);
        }
    }
}
