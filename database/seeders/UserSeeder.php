<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Super Admin',   'email' => 'superadmin@klinik.com', 'role' => 'superadmin'],
            ['name' => 'Admin Klinik',  'email' => 'admin@klinik.com',      'role' => 'admin'],
            ['name' => 'Dr. Andi',      'email' => 'dokter@klinik.com',     'role' => 'dokter'],
            ['name' => 'Ns. Siti',      'email' => 'perawat@klinik.com',    'role' => 'perawat'],
            ['name' => 'Apt. Rina',     'email' => 'apoteker@klinik.com',   'role' => 'apoteker'],
            ['name' => 'Kasir Budi',    'email' => 'kasir@klinik.com',      'role' => 'kasir'],
            ['name' => 'Pasien Demo',   'email' => 'pasien@klinik.com',     'role' => 'pasien'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'      => $data['name'],
                    'password'  => Hash::make('password'),
                    'phone'     => '0812345678' . rand(10, 99),
                    'is_active' => true,
                ]
            );

            $user->syncRoles([$data['role']]);
        }

        $this->command->info('✅ ' . count($users) . ' user default berhasil dibuat.');
    }
}