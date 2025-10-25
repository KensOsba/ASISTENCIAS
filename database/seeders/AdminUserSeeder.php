<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrador del Sistema',
            'email' => 'edgar.tequihuactle.calihua@gmail.com',
            'password' => bcrypt('12345678'),
        ]);

        $admin->assignRole('Administrador');
    }
}
