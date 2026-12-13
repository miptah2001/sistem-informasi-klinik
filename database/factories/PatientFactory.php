<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        $namaDepanL = ['Budi', 'Agus', 'Rudi', 'Joko', 'Bambang', 'Ahmad', 'Hendra', 'Dedi', 'Eko', 'Rizki'];
        $namaDepanP = ['Siti', 'Dewi', 'Ani', 'Rina', 'Maya', 'Fitri', 'Rahma', 'Indah', 'Putri', 'Lina'];
        $namaBelakang = ['Santoso', 'Wijaya', 'Pratama', 'Lestari', 'Kusuma', 'Saputra', 'Handayani', 'Sari', 'Hidayat', 'Nugroho'];
        $kota = ['Jakarta', 'Bandung', 'Surabaya', 'Yogyakarta', 'Semarang', 'Medan', 'Palembang', 'Makassar', 'Denpasar', 'Malang'];
        $pekerjaan = ['Karyawan Swasta', 'Wiraswasta', 'PNS', 'Guru', 'Dokter', 'Pelajar', 'Mahasiswa', 'Ibu Rumah Tangga', 'Buruh', 'Petani'];
        $agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];

        $jk = $this->faker->randomElement(['L', 'P']);
        $namaDepan = $jk === 'L' ? $this->faker->randomElement($namaDepanL) : $this->faker->randomElement($namaDepanP);
        $nama = $namaDepan . ' ' . $this->faker->randomElement($namaBelakang);

        return [
            'no_rm' => 'RM' . str_pad((string) $this->faker->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'nik' => $this->faker->unique()->numerify('################'),
            'nama_lengkap' => $nama,
            'tempat_lahir' => $this->faker->randomElement($kota),
            'tanggal_lahir' => $this->faker->dateTimeBetween('-70 years', '-1 years')->format('Y-m-d'),
            'jenis_kelamin' => $jk,
            'golongan_darah' => $this->faker->randomElement(['A', 'B', 'AB', 'O', '-']),
            'alamat' => 'Jl. ' . $this->faker->streetName() . ' No. ' 
                        . $this->faker->numberBetween(1, 200) 
                        . ', ' . $this->faker->randomElement($kota),
            'no_telp' => '08' . $this->faker->numerify('##########'),
            'email' => $this->faker->safeEmail(),
            'pekerjaan' => $this->faker->randomElement($pekerjaan),
            'agama' => $this->faker->randomElement($agama),
            'status_pernikahan' => $this->faker->randomElement(['belum_menikah', 'menikah', 'cerai']),
            'nama_penanggung_jawab' => $this->faker->optional(0.6)->name(),
            'no_telp_penanggung_jawab' => $this->faker->optional(0.6)->numerify('08##########'),
            'alergi' => $this->faker->optional(0.3)->randomElement(['Seafood', 'Kacang', 'Debu', 'Penisilin', 'Udang', 'Telur']),
            'riwayat_penyakit' => $this->faker->optional(0.4)->randomElement([
                'Hipertensi', 'Diabetes Melitus', 'Asma', 'Jantung', 'Kolesterol tinggi',
            ]),
        ];
    }
}