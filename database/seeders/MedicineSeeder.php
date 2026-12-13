<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $obat = [
            // [nama, kategori, satuan, harga_beli, harga_jual]
            ['Paracetamol 500mg', 'Analgesik & Antipiretik', 'Tablet', 200, 500],
            ['Paracetamol 250mg Sirup', 'Analgesik & Antipiretik', 'Botol', 8000, 12000],
            ['Ibuprofen 400mg', 'Analgesik & Antipiretik', 'Tablet', 500, 1000],
            ['Asam Mefenamat 500mg', 'Analgesik & Antipiretik', 'Tablet', 400, 800],
            ['Antalgin 500mg', 'Analgesik & Antipiretik', 'Tablet', 300, 700],
            ['Aspirin 80mg', 'Analgesik & Antipiretik', 'Tablet', 150, 400],
            ['Amoxicillin 500mg', 'Antibiotik', 'Kapsul', 800, 1500],
            ['Amoxicillin Sirup', 'Antibiotik', 'Botol', 15000, 22000],
            ['Ampicillin 500mg', 'Antibiotik', 'Kapsul', 700, 1300],
            ['Ciprofloxacin 500mg', 'Antibiotik', 'Tablet', 1200, 2000],
            ['Azithromycin 500mg', 'Antibiotik', 'Tablet', 3500, 5500],
            ['Cefadroxil 500mg', 'Antibiotik', 'Kapsul', 1500, 2500],
            ['Metronidazole 500mg', 'Antibiotik', 'Tablet', 400, 800],
            ['Cotrimoxazole 480mg', 'Antibiotik', 'Tablet', 300, 600],
            ['Antasida Doen', 'Antasida', 'Tablet', 100, 300],
            ['Antasida Sirup', 'Antasida', 'Botol', 6000, 9000],
            ['Omeprazole 20mg', 'Obat Lambung', 'Kapsul', 800, 1500],
            ['Lansoprazole 30mg', 'Obat Lambung', 'Kapsul', 1200, 2200],
            ['Ranitidine 150mg', 'Obat Lambung', 'Tablet', 400, 800],
            ['Sucralfate Sirup', 'Obat Lambung', 'Botol', 18000, 28000],
            ['Domperidone 10mg', 'Obat Lambung', 'Tablet', 300, 700],
            ['Cetirizine 10mg', 'Antihistamin', 'Tablet', 300, 700],
            ['Loratadine 10mg', 'Antihistamin', 'Tablet', 400, 800],
            ['Chlorpheniramine 4mg', 'Antihistamin', 'Tablet', 150, 400],
            ['Diphenhydramine 25mg', 'Antihistamin', 'Tablet', 250, 600],
            ['Dexamethasone 0,5mg', 'Antihistamin', 'Tablet', 100, 300],
            ['Vitamin C 500mg', 'Vitamin & Suplemen', 'Tablet', 200, 500],
            ['Vitamin B Complex', 'Vitamin & Suplemen', 'Tablet', 250, 600],
            ['Vitamin D3 1000 IU', 'Vitamin & Suplemen', 'Tablet', 500, 1200],
            ['Multivitamin Sirup', 'Vitamin & Suplemen', 'Botol', 15000, 23000],
            ['Zinc 20mg', 'Vitamin & Suplemen', 'Tablet', 400, 900],
            ['OBH Combi Batuk Flu', 'Obat Batuk & Flu', 'Botol', 12000, 18000],
            ['Bisolvon 8mg', 'Obat Batuk & Flu', 'Tablet', 300, 700],
            ['Ambroxol 30mg', 'Obat Batuk & Flu', 'Tablet', 200, 500],
            ['Dextromethorphan 15mg', 'Obat Batuk & Flu', 'Tablet', 400, 800],
            ['GG Sirup', 'Obat Batuk & Flu', 'Botol', 8000, 13000],
            ['Salbutamol 2mg', 'Obat Batuk & Flu', 'Tablet', 300, 700],
            ['Becom-Zet Sirup', 'Vitamin & Suplemen', 'Botol', 20000, 30000],
            ['Betadine Solution 60ml', 'Obat Kulit', 'Botol', 12000, 18000],
            ['Betadine Salep', 'Obat Kulit', 'Tube', 15000, 22000],
            ['Hydrocortisone 1% Krim', 'Obat Kulit', 'Tube', 8000, 14000],
            ['Caladine Lotion', 'Obat Kulit', 'Botol', 18000, 26000],
            ['Gentamicin Salep', 'Obat Kulit', 'Tube', 7000, 12000],
            ['Ketoconazole Krim 2%', 'Obat Kulit', 'Tube', 10000, 16000],
            ['Clotrimazole Krim 1%', 'Obat Kulit', 'Tube', 9000, 14000],
            ['Insto Regular', 'Obat Mata', 'Botol', 10000, 15000],
            ['Cendo Xitrol Tetes Mata', 'Obat Mata', 'Botol', 25000, 40000],
            ['Rohto Cool', 'Obat Mata', 'Botol', 12000, 18000],
            ['Cendo Pantocain Tetes', 'Obat Mata', 'Botol', 20000, 32000],
            ['Amoxicillin 250mg Sirup Kering', 'Antibiotik', 'Botol', 12000, 18000],
            ['Amlodipine 5mg', 'Obat Hipertensi', 'Tablet', 300, 700],
            ['Amlodipine 10mg', 'Obat Hipertensi', 'Tablet', 500, 1000],
            ['Captopril 25mg', 'Obat Hipertensi', 'Tablet', 250, 600],
            ['Lisinopril 10mg', 'Obat Hipertensi', 'Tablet', 400, 900],
            ['Valsartan 80mg', 'Obat Hipertensi', 'Tablet', 1500, 2800],
            ['Bisoprolol 5mg', 'Obat Hipertensi', 'Tablet', 800, 1600],
            ['Hydrochlorothiazide 25mg', 'Obat Hipertensi', 'Tablet', 200, 500],
            ['Furosemide 40mg', 'Obat Hipertensi', 'Tablet', 200, 500],
            ['Simvastatin 20mg', 'Obat Hipertensi', 'Tablet', 400, 900],
            ['Metformin 500mg', 'Obat Hipertensi', 'Tablet', 300, 700],
            ['Glibenclamide 5mg', 'Obat Hipertensi', 'Tablet', 200, 500],
            ['Glimepiride 2mg', 'Obat Hipertensi', 'Tablet', 600, 1200],
            ['Insulin Rapid 100 IU', 'Obat Hipertensi', 'Vial', 80000, 120000],
            ['Ketorolac 30mg Injeksi', 'Analgesik & Antipiretik', 'Ampul', 8000, 14000],
            ['Tramadol 50mg', 'Analgesik & Antipiretik', 'Kapsul', 1000, 2000],
            ['Codeine 10mg', 'Analgesik & Antipiretik', 'Tablet', 800, 1600],
            ['Mefenamic Acid 500mg', 'Analgesik & Antipiretik', 'Tablet', 350, 800],
            ['Piroxicam 20mg', 'Analgesik & Antipiretik', 'Tablet', 400, 900],
            ['Meloxicam 15mg', 'Analgesik & Antipiretik', 'Tablet', 700, 1400],
            ['Diclofenac 50mg', 'Analgesik & Antipiretik', 'Tablet', 400, 900],
            ['Natrium Diklofenak Gel', 'Obat Kulit', 'Tube', 15000, 25000],
            ['Voltaren Emulgel', 'Obat Kulit', 'Tube', 28000, 42000],
            ['Counterpain Cream', 'Obat Kulit', 'Tube', 18000, 28000],
            ['Salonpas Koyo', 'Obat Kulit', 'Pack', 8000, 14000],
            ['Tolak Angin Cair', 'Vitamin & Suplemen', 'Sachet', 2500, 4000],
            ['Antangin JRG Cair', 'Vitamin & Suplemen', 'Sachet', 2000, 3500],
            ['Bodrex Tablet', 'Analgesik & Antipiretik', 'Tablet', 100, 300],
            ['Panadol Biru', 'Analgesik & Antipiretik', 'Tablet', 500, 1000],
            ['Panadol Merah', 'Analgesik & Antipiretik', 'Tablet', 600, 1200],
            ['Sanmol Sirup', 'Analgesik & Antipiretik', 'Botol', 12000, 18000],
            ['Tempra Sirup', 'Analgesik & Antipiretik', 'Botol', 20000, 30000],
            ['Proris Suspensi', 'Analgesik & Antipiretik', 'Botol', 22000, 32000],
            ['Cefixime 100mg', 'Antibiotik', 'Kapsul', 2000, 3500],
            ['Levofloxacin 500mg', 'Antibiotik', 'Tablet', 2500, 4000],
            ['Clindamycin 300mg', 'Antibiotik', 'Kapsul', 1500, 2500],
            ['Erythromycin 500mg', 'Antibiotik', 'Tablet', 800, 1500],
            ['Doxycycline 100mg', 'Antibiotik', 'Kapsul', 400, 900],
            ['Nystatin Tetes', 'Antibiotik', 'Botol', 15000, 24000],
            ['Fluconazole 150mg', 'Antibiotik', 'Kapsul', 3000, 5000],
            ['Acyclovir 400mg', 'Antibiotik', 'Tablet', 1500, 2800],
            ['Ondansetron 4mg', 'Obat Lambung', 'Tablet', 800, 1500],
            ['Methylprednisolone 4mg', 'Antihistamin', 'Tablet', 400, 900],
            ['Prednisone 5mg', 'Antihistamin', 'Tablet', 200, 500],
            ['Salbutamol Inhaler', 'Obat Batuk & Flu', 'Inhaler', 45000, 65000],
            ['Seretide Inhaler', 'Obat Batuk & Flu', 'Inhaler', 250000, 350000],
            ['Budesonide Nebulizer', 'Obat Batuk & Flu', 'Ampul', 25000, 40000],
            ['Lacto-B', 'Vitamin & Suplemen', 'Sachet', 3000, 5000],
            ['Diapet Sirup', 'Obat Lambung', 'Botol', 15000, 22000],
            ['Oralit 200', 'Vitamin & Suplemen', 'Sachet', 1000, 2000],
            ['Loperamide 2mg', 'Obat Lambung', 'Tablet', 300, 700],
            ['Rivanol Solution', 'Obat Kulit', 'Botol', 8000, 13000],
            ['Hansaplast', 'Obat Kulit', 'Pack', 5000, 8000],
        ];

        $categories = MedicineCategory::all()->keyBy('nama');
        $counter = 1;

        foreach ($obat as $o) {
            [$nama, $kategori, $satuan, $hargaBeli, $hargaJual] = $o;
            
            Medicine::create([
                'kode' => 'OBT' . str_pad((string) $counter, 5, '0', STR_PAD_LEFT),
                'nama' => $nama,
                'category_id' => $categories[$kategori]->id ?? null,
                'satuan' => $satuan,
                'stok' => rand(20, 300),
                'stok_minimum' => 10,
                'harga_beli' => $hargaBeli,
                'harga_jual' => $hargaJual,
                'expired_date' => now()->addMonths(rand(3, 36)),
                'lokasi_rak' => 'R' . rand(1, 10) . '-' . strtoupper(substr($nama, 0, 2)),
                'is_active' => true,
            ]);

            $counter++;
        }

        $this->command->info('✅ ' . count($obat) . ' obat berhasil dibuat.');
    }
}