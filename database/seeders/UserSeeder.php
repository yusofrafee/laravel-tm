<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User (Type 1)
        User::factory()->create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'user_type' => 1,
            'gender' => 'Male',
            'dob' => '1990-01-01',
            'race' => 'Test',
            'religion' => 'Test',
            'address' => 'Test Address',
            'phone' => '1234567890',
        ]);

        // HR User (Type 2)
        User::factory()->create([
            'first_name' => 'HR',
            'last_name' => 'User',
            'email' => 'hr@example.com',
            'password' => 'password',
            'user_type' => 2,
            'gender' => 'Female',
            'dob' => '1992-05-15',
            'race' => 'Test',
            'religion' => 'Test',
            'address' => 'Test Address',
            'phone' => '0987654321',
        ]);

        // Employee User (Type 3)
        User::factory()->create([
            'first_name' => 'Employee',
            'last_name' => 'User',
            'email' => 'employee@example.com',
            'password' => 'password',
            'user_type' => 3,
            'gender' => 'Male',
            'dob' => '1995-10-20',
            'race' => 'Test',
            'religion' => 'Test',
            'address' => 'Test Address',
            'phone' => '1122334455',
        ]);
    }
}
