<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class PejabatUserSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'pimpinan']);
        Role::firstOrCreate(['name' => 'staff']);

        $accounts = [
            // === ADMINISTRATOR SISTEM ===
            [
                'name' => 'Administrator',
                'email' => 'admin@narasi.com',
                'password' => 'admin123456',
                'division' => 'Administrasi Umum',
                'role' => 'admin'
            ],

            // === PEJABAT STRUKTURAL / PIMPINAN (VERIFIKATOR & PENANDATANGAN RESMI) ===
            [
                'name' => 'Antonius Bambang Agung Adrijanto, S.I.',
                'email' => 'sekwan@narasi.com',
                'password' => 'sekwan123',
                'division' => 'Pimpinan DPRD / Sekretariat Dewan',
                'role' => 'pimpinan'
            ],
            [
                'name' => 'Tutiek Susiatun, S.I.P',
                'email' => 'kabag.umum@narasi.com',
                'password' => 'kabagumum123',
                'division' => 'Administrasi Umum',
                'role' => 'pimpinan'
            ],
            [
                'name' => 'Agus Hariyadi, S.E., M.M',
                'email' => 'kasubag.umum@narasi.com',
                'password' => 'umum123',
                'division' => 'Sub Bagian Umum dan Kepegawaian',
                'role' => 'pimpinan'
            ],
            [
                'name' => 'Siti Maryam, S.I.P',
                'email' => 'kasubag.keuangan@narasi.com',
                'password' => 'keu123',
                'division' => 'Sub Bagian Keuangan',
                'role' => 'pimpinan'
            ],
            [
                'name' => 'Juwita Rossaly Mokalu, S.E.',
                'email' => 'perencanaan@narasi.com',
                'password' => 'perencanaan123',
                'division' => 'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
                'role' => 'pimpinan'
            ],

            // === STAF PELAKSANA / KONSEPTOR PERSURATAN (GENERIC PER BAGIAN) ===
            [
                'name' => 'Staf Bagian Keuangan',
                'email' => 'staff.keuangan@narasi.com',
                'password' => 'stafkeu123',
                'division' => 'Sub Bagian Keuangan',
                'role' => 'staff'
            ],
            [
                'name' => 'Staf Bagian Umum & Kepegawaian',
                'email' => 'staff.umum@narasi.com',
                'password' => 'stafumum123',
                'division' => 'Sub Bagian Umum dan Kepegawaian',
                'role' => 'staff'
            ],
            [
                'name' => 'Staf Bagian Perencanaan',
                'email' => 'staff.perencanaan@narasi.com',
                'password' => 'stafperencanaan123',
                'division' => 'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
                'role' => 'staff'
            ],
            [
                'name' => 'Staf Administrasi Umum',
                'email' => 'staff.adum@narasi.com',
                'password' => 'stafadum123',
                'division' => 'Administrasi Umum',
                'role' => 'staff'
            ],
            [
                'name' => 'Staf Sekretariat Dewan',
                'email' => 'staff.sekwan@narasi.com',
                'password' => 'stafsekwan123',
                'division' => 'Pimpinan DPRD / Sekretariat Dewan',
                'role' => 'staff'
            ]
        ];

        foreach ($accounts as $item) {
            $user = User::updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'password' => Hash::make($item['password']),
                    'division' => $item['division']
                ]
            );
            $user->syncRoles([$item['role']]);
        }
    }
}
