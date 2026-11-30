<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@narasi.com'],
            [
                'name' => 'Administrator',
                'password' => 'admin123456',
            ]
        );
        $admin->syncRoles(['admin']);

        $pimpinan = User::updateOrCreate(
            ['email' => 'pimpinan@narasi.com'],
            [
                'name' => 'Pimpinan',
                'password' => 'pimpinan123456',
            ]
        );
        $pimpinan->syncRoles(['pimpinan']);

        $staff = User::updateOrCreate(
            ['email' => 'staff@narasi.com'],
            [
                'name' => 'Staff',
                'password' => 'staff123456',
            ]
        );
        $staff->syncRoles(['staff']);
    }
}