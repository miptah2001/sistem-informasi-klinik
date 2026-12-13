<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        // Generate 50 pasien via factory
        Patient::factory()->count(50)->create();
        $this->command->info('✅ 50 pasien berhasil dibuat.');
    }
}