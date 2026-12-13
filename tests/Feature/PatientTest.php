<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolePermissionSeeder::class);
        $this->seed(\Database\Seeders\UserSeeder::class);
    }

    public function test_admin_can_create_patient(): void
    {
        $admin = User::where('email', 'admin@klinik.com')->first();

        $response = $this->actingAs($admin)->post('/admin/patients', [
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Test Pasien',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'golongan_darah' => 'O',
            'alamat' => 'Jl. Test No. 1',
            'no_telp' => '081234567890',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('patients', [
            'nama_lengkap' => 'Test Pasien',
            'nik' => '1234567890123456',
        ]);
    }

    public function test_nik_must_be_unique(): void
    {
        $admin = User::where('email', 'admin@klinik.com')->first();

        Patient::create([
            'no_rm' => 'RM000001',
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Existing',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'golongan_darah' => '-',
            'alamat' => 'Test',
            'no_telp' => '081234567890',
        ]);

        $response = $this->actingAs($admin)->post('/admin/patients', [
            'nik' => '1234567890123456',
            'nama_lengkap' => 'Duplicate',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'golongan_darah' => 'O',
            'alamat' => 'Test',
            'no_telp' => '081234567890',
        ]);

        $response->assertSessionHasErrors('nik');
    }
}