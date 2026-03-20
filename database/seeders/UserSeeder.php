<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Administrateur',
            'email'     => 'admin@elearning.ma',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Prof. Ahmed Bennani',
            'email'     => 'ahmed@elearning.ma',
            'password'  => Hash::make('password'),
            'role'      => 'professor',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Étudiant Test',
            'email'     => 'etudiant@elearning.ma',
            'password'  => Hash::make('password'),
            'role'      => 'student',
            'is_active' => true,
        ]);
    }
}
