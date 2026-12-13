<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            \Database\Seeders\RolePermissionSeeder::class,
            \Database\Seeders\UserSeeder::class,
            \Database\Seeders\PoliklinikSeeder::class,
            \Database\Seeders\DoctorSeeder::class,
        ]);
    }

    public function test_registration_number_is_unique(): void
    {
        $doctor = Doctor::first();
        $patient = Patient::create([
            'no_rm' => 'RM000001',
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Test',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'golongan_darah' => '-',
            'alamat' => 'Test',
            'no_telp' => '081234567890',
        ]);

        $reg1 = Registration::create([
            'no_registrasi' => Registration::generateNoRegistrasi(),
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'poliklinik_id' => $doctor->poliklinik_id,
            'tanggal_kunjungan' => today(),
            'keluhan' => 'Test 1',
            'jenis_pasien' => 'umum',
            'status' => 'menunggu',
            'antrian_number' => 1,
        ]);

        $reg2No = Registration::generateNoRegistrasi();

        $this->assertNotEquals($reg1->no_registrasi, $reg2No);
    }
}