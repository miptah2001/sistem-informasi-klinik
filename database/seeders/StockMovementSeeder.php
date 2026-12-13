<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = Medicine::all();
        $users = \App\Models\User::role('apoteker')->get();

        if ($medicines->isEmpty()) {
            $this->command->warn('⚠️ Obat kosong, skip stock movement.');
            return;
        }

        $keterangan = [
            'in' => ['Restock supplier', 'Pembelian rutin', 'Retur dari pasien'],
            'out' => ['Terjual ke pasien', 'Resep dokter', 'Obat rusak/expired'],
            'adjust' => ['Stock opname bulanan', 'Koreksi data'],
        ];

        for ($i = 0; $i < 30; $i++) {
            $medicine = $medicines->random();
            $tipe = collect(['in', 'in', 'out', 'out', 'out', 'adjust'])->random();
            $stokSebelum = rand(20, 200);

            if ($tipe === 'in') {
                $jumlah = rand(10, 50);
                $stokSesudah = $stokSebelum + $jumlah;
            } elseif ($tipe === 'out') {
                $jumlah = rand(1, min(10, $stokSebelum - 1));
                $stokSesudah = $stokSebelum - $jumlah;
            } else {
                $jumlah = rand(1, 5);
                $stokSesudah = $stokSebelum;
            }

            StockMovement::create([
                'medicine_id' => $medicine->id,
                'tipe' => $tipe,
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => collect($keterangan[$tipe])->random(),
                'user_id' => $users->isNotEmpty() ? $users->random()->id : null,
                'created_at' => now()->subDays(rand(0, 30)),
            ]);
        }

        $this->command->info('✅ 30 stock movements berhasil dibuat.');
    }
}