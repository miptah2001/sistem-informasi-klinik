<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\JadwalDokter;
use App\Models\Poliklinik;
use Illuminate\Database\Seeder;

class JadwalDokterSeeder extends Seeder
{
    public function run(): void
    {
        $hari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];
        $doctors = Doctor::with('poliklinik')->get();

        foreach ($doctors as $doctor) {
            if (!$doctor->poliklinik) continue;

            // Setiap dokter punya 2-3 jadwal per minggu
            $jumlahJadwal = rand(2, 3);
            $hariPilih = collect($hari)->random($jumlahJadwal);

            foreach ($hariPilih as $i => $h) {
                $mulai = match ($i) {
                    0 => '08:00:00',
                    1 => '13:00:00',
                    default => '16:00:00',
                };
                $selesai = match ($i) {
                    0 => '12:00:00',
                    1 => '16:00:00',
                    default => '20:00:00',
                };

                JadwalDokter::create([
                    'doctor_id' => $doctor->id,
                    'poliklinik_id' => $doctor->poliklinik->id,
                    'hari' => $h,
                    'jam_mulai' => $mulai,
                    'jam_selesai' => $selesai,
                    'kuota' => 20,
                    'is_active' => true,
                ]);
            }
        }

        $this->command->info('✅ Jadwal dokter berhasil dibuat (' . JadwalDokter::count() . ' jadwal).');
    }
}