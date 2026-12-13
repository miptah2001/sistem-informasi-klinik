<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

          // ============ BUAT PERMISSIONS ============

          $permissions = [
            //pasien

            'patient.view','patient.create','patient.edit','patient.delete',
            
            //Dokter
            'doctor.view','doctor.create','doctor.edit','doctor.delete',

            //poliklinik

            'poliklinik.view','poliklinik.manage',

            //jadwa;

            'jadwal.view','jadwal.manage',

            //Registrasi

            'registration.view','registration.create','registration.edit','registration.delete',

            // rekam medis

            'medical_record.view','medical_record.create','medical_record.edit',

            //resep

            'prescription.view', 'prescription.create', 'prescription.process',

            //pembayaran

            'payment.view','payment.create','payment.process',

            //obat
             'medicine.view', 'medicine.create', 'medicine.edit', 'medicine.delete',

             //supplier

             'supplier.view','supplier.manage',

             //laporan

             'report.view','report.export',


          ];

          foreach($permissions as $perm){
            Permission::firstOrCreate(['name' => $perm]);
          }

          // ============ BUAT ROLES ============
        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $admin      = Role::firstOrCreate(['name' => 'admin']);
        $dokter     = Role::firstOrCreate(['name' => 'dokter']);
        $perawat    = Role::firstOrCreate(['name' => 'perawat']);
        $apoteker   = Role::firstOrCreate(['name' => 'apoteker']);
        $kasir      = Role::firstOrCreate(['name' => 'kasir']);
        $pasien     = Role::firstOrCreate(['name' => 'pasien']);

         // ============ ASSIGN PERMISSIONS ============
        $superadmin->givePermissionTo(Permission::all());
        $admin->givePermissionTo(Permission::all());

        $dokter->givePermissionTo([
            'patient.view',
            'registration.view',
            'medical_record.view', 'medical_record.create', 'medical_record.edit',
            'prescription.view', 'prescription.create',
        ]);

        $perawat->givePermissionTo([
            'patient.view',
            'registration.view', 'registration.edit',
            'medical_record.view', 'medical_record.edit',
        ]);

        $apoteker->givePermissionTo([
            'prescription.view', 'prescription.process',
            'medicine.view', 'medicine.create', 'medicine.edit',
        ]);

        $kasir->givePermissionTo([
            'registration.view',
            'payment.view', 'payment.create', 'payment.process',
            'report.view',
        ]);

        $pasien->givePermissionTo([
            'patient.view',
        ]);
        $this->command->info('✅ Roles & permissions berhasil dibuat.');
    }
}
