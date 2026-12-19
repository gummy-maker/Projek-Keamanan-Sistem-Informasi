<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@siakad.test',
                'password' => 'password123',
                'role' => 'super_admin',
            ],
            [
                'name' => 'Admin SIAKAD',
                'email' => 'admin@siakad.test',
                'password' => 'password123',
                'role' => 'admin',
            ],
            [
                'name' => 'Dosen SIAKAD',
                'email' => 'dosen@siakad.test',
                'password' => 'password123',
                'role' => 'dosen',
            ],
            [
                'name' => 'Mahasiswa SIAKAD',
                'email' => 'mahasiswa@siakad.test',
                'password' => 'password123',
                'role' => 'mahasiswa',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
