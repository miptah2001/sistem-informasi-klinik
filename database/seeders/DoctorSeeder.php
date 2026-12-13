<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Poliklinik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['name' => 'dr. Andi Wijaya, Sp.PD',       'sip' => 'SIP-001/2024', 'spesialisasi' => 'Dokter Umum',      'poli' => 'POL001', 'biaya' => 75000],
            ['name' => 'dr. Siti Nurhaliza, Sp.A',      'sip' => 'SIP-002/2024', 'spesialisasi' => 'Spesialis Anak',   'poli' => 'POL003', 'biaya' => 150000],
            ['name' => 'dr. Rudi Hartono, Sp.PD',       'sip' => 'SIP-003/2024', 'spesialisasi' => 'Penyakit Dalam',   'poli' => 'POL004', 'biaya' => 200000],
            ['name' => 'drg. Dewi Lestari',            'sip' => 'SIP-004/2024', 'spesialisasi' => 'Dokter Gigi',      'poli' => 'POL002', 'biaya' => 100000],
            ['name' => 'dr. Agus Santoso, Sp.OG',       'sip' => 'SIP-005/2024', 'spesialisasi' => 'Kandungan',        'poli' => 'POL005', 'biaya' => 250000],
            ['name' => 'dr. Maya Putri, Sp.A',          'sip' => 'SIP-006/2024', 'spesialisasi' => 'Spesialis Anak',   'poli' => 'POL003', 'biaya' => 150000],
            ['name' => 'dr. Joko Prasetyo',             'sip' => 'SIP-007/2024', 'spesialisasi' => 'Dokter Umum',      'poli' => 'POL001', 'biaya' => 75000],
            ['name' => 'drg. Fitri Handayani',          'sip' => 'SIP-008/2024', 'spesialisasi' => 'Dokter Gigi',      'poli' => 'POL002', 'biaya' => 100000],
            ['name' => 'dr. Bambang Susilo, Sp.PD',     'sip' => 'SIP-009/2024', 'spesialisasi' => 'Penyakit Dalam',   'poli' => 'POL004', 'biaya' => 200000],
            ['name' => 'dr. Rina Wulandari, Sp.OG',     'sip' => 'SIP-010/2024', 'spesialisasi' => 'Kandungan',        'poli' => 'POL005', 'biaya' => 250000],
        ];

        foreach ($doctors as $i => $d) {
            // Buat user untuk dokter
            $email = 'dokter' . ($i + 1) . '@klinik.com';
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $d['name'],
                    'password' => Hash::make('password'),
                    'phone' => '0812' . str_pad((string) (10000000 + $i), 8, '0', STR_PAD_LEFT),
                    'is_active' => true,
                ]
            );
            $user->syncRoles(['dokter']);

            $poli = Poliklinik::where('kode', $d['poli'])->first();

            Doctor::updateOrCreate(
                ['sip_number' => $d['sip']],
                [
                    'user_id' => $user->id,
                    'poliklinik_id' => $poli?->id,
                    'sip_number' => $d['sip'],
                    'spesialisasi' => $d['spesialisasi'],
                    'biaya_konsultasi' => $d['biaya'],
                    'bio' => 'Dokter ' . $d['name'] . ' berpengalaman di bidang ' . $d['spesialisasi'] . '.',
                     'jadwal_praktik' => 'Senin-Jumat, 08:00-14:00',
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('✅ 10 dokter berhasil dibuat (password: password).');
    }
}