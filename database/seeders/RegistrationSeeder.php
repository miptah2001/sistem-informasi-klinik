<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\Patient;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        // ============ BERSIHKAN DATA LAMA (opsional, untuk idempotent) ============
        // Hapus semua registrasi yang tanggalnya >= 30 hari terakhir
        // Ini mencegah duplikat saat seeder dijalankan ulang
        Registration::whereDate('tanggal_kunjungan', '>=', now()->subDays(31))
            ->forceDelete();

        $patients = Patient::all();
        $doctors = Doctor::all();

        if ($patients->isEmpty() || $doctors->isEmpty()) {
            $this->command->warn('⚠️ Pasien/dokter kosong, skip seeder registrasi.');
            return;
        }

        $jenis = ['umum', 'umum', 'umum', 'bpjs', 'asuransi'];
        $keluhanList = [
            'Demam dan batuk sejak 3 hari',
            'Sakit kepala berulang',
            'Nyeri perut bagian bawah',
            'Pusing dan mual',
            'Sakit gigi berlubang',
            'Kontrol rutin hipertensi',
            'Gatal-gatal di kulit',
            'Nyeri sendi lutut',
            'Batuk berdahak',
            'Sesak napas ringan',
        ];

        // ============ GLOBAL COUNTER ============
        // Gunakan counter global untuk memastikan no_registrasi unik
        $globalCounter = 1;
        $totalCreated = 0;

        for ($day = 30; $day >= 0; $day--) {
            $tanggal = now()->subDays($day)->toDateString();
            $jumlahPerHari = $day === 0 ? 8 : rand(3, 10);

            // ============ ANTI-DUPLIKAT PER DOKTER ============
            // Reset antrian per dokter per hari (simpan dalam array)
            $antrianPerDokter = [];

            for ($i = 0; $i < $jumlahPerHari; $i++) {
                if ($totalCreated >= 200) break 2;

                $doctor = $doctors->random();
                $patient = $patients->random();
                $jadwal = JadwalDokter::where('doctor_id', $doctor->id)->inRandomOrder()->first();

                // ============ ANTRIAN PER DOKTER ============
                $antrianPerDokter[$doctor->id] = ($antrianPerDokter[$doctor->id] ?? 0) + 1;
                $antrian = $antrianPerDokter[$doctor->id];

                // ============ NO REGISTRASI UNIK ============
                // Format: REG + Ymd + counter global (4 digit)
                $noRegistrasi = 'REG' . str_replace('-', '', $tanggal) 
                                . str_pad((string) $globalCounter, 4, '0', STR_PAD_LEFT);

                // Cek jika masih duplikat (paranoid safety), increment
                while (Registration::withTrashed()->where('no_registrasi', $noRegistrasi)->exists()) {
                    $globalCounter++;
                    $noRegistrasi = 'REG' . str_replace('-', '', $tanggal) 
                                    . str_pad((string) $globalCounter, 4, '0', STR_PAD_LEFT);
                }

                $status = $day === 0
                    ? collect(['menunggu', 'menunggu', 'dipanggil', 'diperiksa', 'selesai'])->random()
                    : 'selesai';

                Registration::create([
                    'no_registrasi' => $noRegistrasi,
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'poliklinik_id' => $doctor->poliklinik_id,
                    'jadwal_id' => $jadwal?->id,
                    'tanggal_kunjungan' => $tanggal,
                    'keluhan' => collect($keluhanList)->random(),
                    'jenis_pasien' => collect($jenis)->random(),
                    'status' => $status,
                    'antrian_number' => $antrian,
                ]);

                $globalCounter++;
                $totalCreated++;
            }
        }

        $this->command->info("✅ {$totalCreated} registrasi berhasil dibuat.");
    }
}