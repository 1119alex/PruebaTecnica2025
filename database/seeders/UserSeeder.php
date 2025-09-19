<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('administrador');

        $tecnico = User::firstOrCreate(
            ['email' => 'tecnico@example.com'],
            [
                'name' => 'Técnico',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $tecnico->assignRole('tecnico');
    }
}
