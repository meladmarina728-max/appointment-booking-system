<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@clinic.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $doctors = [
            ['name' => 'Dr. Ahmed Hassan', 'email' => 'ahmed.hassan@clinic.com', 'specialization' => 'Cardiology'],
            ['name' => 'Dr. Sara Mahmoud', 'email' => 'sara.mahmoud@clinic.com', 'specialization' => 'Dermatology'],
            ['name' => 'Dr. Omar Khaled', 'email' => 'omar.khaled@clinic.com', 'specialization' => 'Pediatrics'],
            ['name' => 'Dr. Nour Ibrahim', 'email' => 'nour.ibrahim@clinic.com', 'specialization' => 'Dentistry'],
        ];

        foreach ($doctors as $doctor) {
            User::create([
                'name' => $doctor['name'],
                'email' => $doctor['email'],
                'password' => Hash::make('password123'),
                'role' => 'doctor',
                'specialization' => $doctor['specialization'],
            ]);
        }
    }
}