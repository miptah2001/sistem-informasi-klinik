<?php

namespace Database\Seeders;

use App\Models\Poliklinik;
use Illuminate\Database\Seeder;

class PoliklinikSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'POL001', 'nama' => 'Poli Umum',      'deskripsi' => 'Layanan kesehatan umum untuk pemeriksaan dasar, konsultasi, dan pengobatan berbagai keluhan ringan hingga sedang.'],
            ['kode' => 'POL002', 'nama' => 'Poli Gigi',      'deskripsi' => 'Perawatan kesehatan gigi dan mulut, pembersihan karang gigi, tambal gigi, hingga konsultasi masalah gigi.'],
            ['kode' => 'POL003', 'nama' => 'Poli Anak',      'deskripsi' => 'Layanan kesehatan khusus anak, imunisasi, pemantauan tumbuh kembang, dan konsultasi masalah kesehatan anak.'],
            ['kode' => 'POL004', 'nama' => 'Poli Penyakit Dalam', 'deskripsi' => 'Penanganan penyakit dalam seperti diabetes, hipertensi, kolesterol, gangguan pencernaan, dan penyakit kronis lainnya.'],
            ['kode' => 'POL005', 'nama' => 'Poli Kandungan', 'deskripsi' => 'Layanan kesehatan ibu, kehamilan, kandungan, KB, dan konsultasi kesehatan reproduksi wanita.'],
        ];

        foreach ($data as $d) {
            Poliklinik::updateOrCreate(['kode' => $d['kode']], $d + ['is_active' => true]);
        }

        $this->command->info('✅ 5 poliklinik berhasil dibuat.');
    }
}