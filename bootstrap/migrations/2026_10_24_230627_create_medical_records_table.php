<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->unique()->contrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->contrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->contrained()->cascadeOnDelete();

            // soap
            $table->text('keluhan_utama');
            $table->text('riwayat_penyakit')->nullable();

            // objextive 

            $table->string('tekanan_darah',  20)->nullable();
            $table->decimal('suhu', 4,1)->nullable();
            $table->decimal('berat_badan',5, 2)->nullable();
            $table->decimal('tinggi_badan', 5, 2)->nullable();
            $table->integer('nadi')->nullable();
            $table->integer('pernapasan')->nullable();

            // asesmenet
            $table->text('diagnosa')->nullable();
            $table->string('icd10_code', 10)->nullable();

            //plan
            $table->text('tindakan')->nullable();
            $table->text('catatan_dokter')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
