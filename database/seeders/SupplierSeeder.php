<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['nama' => 'PT Kimia Farma', 'contact_person' => 'Budi', 'telepon' => '021-5551234', 'email' => 'sales@kimiafarma.co.id'],
            ['nama' => 'PT Kalbe Farma', 'contact_person' => 'Siti', 'telepon' => '021-5555678', 'email' => 'order@kalbe.co.id'],
            ['nama' => 'PT Sanbe Farma', 'contact_person' => 'Andi', 'telepon' => '022-5559012', 'email' => 'info@sanbe.co.id'],
        ];

        foreach ($suppliers as $s) {
            Supplier::create($s);
        }
        
        $this->command->info('3 Supplier berhasil dibuat.');
    }
}