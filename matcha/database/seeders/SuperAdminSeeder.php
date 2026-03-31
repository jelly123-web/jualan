<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate([
            'username' => 'superadmin',
        ], [
            'name' => 'Super Admin',
            'email' => 'superadmin@matcha.com',
            'password' => \Illuminate\Support\Facades\Hash::make('superadmin'),
            'role' => 'superadmin',
        ]);

        \App\Models\User::updateOrCreate([
            'username' => 'pemilik',
        ], [
            'name' => 'Pemilik',
            'email' => 'pemilik@matcha.com',
            'password' => \Illuminate\Support\Facades\Hash::make('pemilik'),
            'role' => 'pemilik',
        ]);
    }
}
