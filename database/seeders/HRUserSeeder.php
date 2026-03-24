<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class HRUserSeeder extends Seeder
{
    public function run()
    {
        // Role CRUD
        $crudRoles = [
            'HRD Training Batam',
            'HRD Manajer Jakarta',
            'HRD Payroll Batam'
        ];

        // Role CRU
        $cruRoles = [
            'HRD Personalia Batam',
            'HRD Asisten Manajer Jakarta'
        ];

        // Role CR
        $crRoles = [
            'HRD Supervisor Jakarta'
        ];

        // Helper untuk membuat user
        $createUser = function ($role, $index = 1) {
            User::create([
                'name' => "$role $index",
                'email' => strtolower(str_replace(' ', '.', $role)) . $index . '@example.com',
                'password' => Hash::make('password'), // default password: "password"
                'role' => $role,
            ]);
        };

        // Buat 1 user per role (bisa disesuaikan jumlahnya)
        foreach ($crudRoles as $role) {
            $createUser($role);
        }

        foreach ($cruRoles as $role) {
            $createUser($role);
        }

        foreach ($crRoles as $role) {
            $createUser($role);
        }

        // Opsional: Buat super admin jika diperlukan
        // User::create([
        //     'name' => 'Super Admin',
        //     'email' => 'admin@example.com',
        //     'password' => Hash::make('password'),
        //     'role' => 'admin',
        // ]);
    }
}