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
        //Seeder Usuarios normales
        $users = [

            [
                'name' => 'María González',
                'email' => 'maria.gonzalez@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Carlos Rodríguez',
                'email' => 'carlos.rodriguez@example.com', 
                'email_verified_at' => now(),
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Ana Martínez',
                'email' => 'ana.martinez@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'David López',
                'email' => 'david.lopez@example.com',
                'email_verified_at' => now(),

                'password' => bcrypt('password123'),
            ],
            [
                'name' => 'Laura Sánchez',
                'email' => 'laura.sanchez@example.com',
                'email_verified_at' => now(),
                'password' => bcrypt('password123'),
            ]
            

            ];

            foreach($users as $user){
                User::create($user);
            }
    }
}
