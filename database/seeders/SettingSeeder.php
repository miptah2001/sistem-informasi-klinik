<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Umum
            ['key' => 'clinic_name', 'value' => 'Klinik Sehat', 'type' => 'string', 'group' => 'umum', 'label' => 'Nama Klinik'],
            ['key' => 'clinic_slogan', 'value' => 'Kesehatan Anda, Prioritas Kami', 'type' => 'string', 'group' => 'umum', 'label' => 'Slogan'],
            ['key' => 'clinic_address', 'value' => 'Jl. Kesehatan No. 123, Jakarta Pusat 10110', 'type' => 'text', 'group' => 'umum', 'label' => 'Alamat'],
            ['key' => 'clinic_phone', 'value' => '021-1234567', 'type' => 'string', 'group' => 'umum', 'label' => 'Telepon'],
            ['key' => 'clinic_email', 'value' => 'info@kliniksehat.com', 'type' => 'email', 'group' => 'umum', 'label' => 'Email'],
            ['key' => 'clinic_whatsapp', 'value' => '6281234567890', 'type' => 'string', 'group' => 'umum', 'label' => 'WhatsApp'],
            ['key' => 'clinic_logo', 'value' => '', 'type' => 'image', 'group' => 'umum', 'label' => 'Logo'],
            
            // Operasional
            ['key' => 'opening_hours', 'value' => 'Senin-Jumat: 08.00-20.00, Sabtu: 08.00-16.00, Minggu: Tutup', 'type' => 'text', 'group' => 'operasional', 'label' => 'Jam Operasional'],
            
            // Pajak
            ['key' => 'default_tax', 'value' => '0', 'type' => 'number', 'group' => 'keuangan', 'label' => 'Pajak Default (%)'],
            
            // Sistem
            ['key' => 'queue_refresh_interval', 'value' => '5000', 'type' => 'number', 'group' => 'sistem', 'label' => 'Queue Refresh (ms)'],
            ['key' => 'enable_whatsapp', 'value' => '0', 'type' => 'boolean', 'group' => 'sistem', 'label' => 'Aktifkan WhatsApp'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], $s);
        }

        $this->command->info('✅ ' . count($settings) . ' settings berhasil dibuat.');
    }
}