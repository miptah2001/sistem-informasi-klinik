<?php

namespace Database\Seeders;

use App\Models\MedicineCategory;
use Illuminate\Database\Seeder;

class MedicineCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Analgesik & Antipiretik', 'deskripsi' => 'Obat pereda nyeri dan penurun demam'],
            ['nama' => 'Antibiotik', 'deskripsi' => 'Obat untuk infeksi bakteri'],
            ['nama' => 'Antasida', 'deskripsi' => 'Obat gangguan lambung'],
            ['nama' => 'Antihistamin', 'deskripsi' => 'Obat alergi'],
            ['nama' => 'Vitamin & Suplemen', 'deskripsi' => 'Vitamin dan suplemen kesehatan'],
            ['nama' => 'Obat Batuk & Flu', 'deskripsi' => 'Obat gejala batuk dan pilek'],
            ['nama' => 'Obat Lambung', 'deskripsi' => 'Obat maag dan gangguan pencernaan'],
            ['nama' => 'Obat Kulit', 'deskripsi' => 'Salep dan krim kulit'],
            ['nama' => 'Obat Mata', 'deskripsi' => 'Tetes mata dan salep mata'],
            ['nama' => 'Obat Hipertensi', 'deskripsi' => 'Obat tekanan darah tinggi'],
        ];

        foreach ($categories as $c) {
            MedicineCategory::firstOrCreate(['nama' => $c['nama']], $c);
        }

        $this->command->info('✅ 10 kategori obat dibuat.');
    }
}