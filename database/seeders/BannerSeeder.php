<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'judul' => 'Kesehatan Anda Prioritas Kami',
                'deskripsi' => 'Layanan kesehatan profesional dengan dokter berpengalaman',
                'link' => '/pendaftaran',
                'urutan' => 1,
            ],
            [
                'judul' => 'Daftar Online Mudah',
                'deskripsi' => 'Daftar tanpa antri, hemat waktu Anda',
                'link' => '/pendaftaran',
                'urutan' => 2,
            ],
        ];

        foreach ($banners as $b) {
            Banner::create($b + ['is_active' => true, 'gambar' => '']);
        }

        $this->command->info('✅ Banner dibuat.');
    }
}