<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            PoliklinikSeeder::class,
            DoctorSeeder::class,
            PatientSeeder::class,
            JadwalDokterSeeder::class,      
            RegistrationSeeder::class,       
            MedicineCategorySeeder::class,
            MedicineSeeder::class,
            StockMovementSeeder::class,
            ArticleSeeder::class,
            BannerSeeder::class,
            SettingSeeder::class,
            SupplierSeeder::class,
        ]);
    }
}
