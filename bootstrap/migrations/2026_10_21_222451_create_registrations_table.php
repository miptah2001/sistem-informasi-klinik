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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('no_registrasi', 30)->unique();
            $table->foreignId('patient_id')->contrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->contrained()->cascadeOnDelete();
            $table->foreignId('poliklinik_id')->contrained('poliklinik')->cascadeOnDelete();
            $table->foreignId('jadwal_id')->nullable()->contrained('jadwal_dokter')->nullOnDelete();
            $table->date('tanggal_kunjungan');
            $table->text('keluhan')->nullable();
            $table->enum('jenis_pasien',['umum','bpjs','asuransi'])->default('umum');
            $table->enum('status', ['menunggu','dipanggil','diperiksa','selesai','batal'])
                        ->default('menunggu');
            $table->integer('antrian_number')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tanggal_kunjungan','status']);
            $table->index(['doctor_id','tanggal_kunjungan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
