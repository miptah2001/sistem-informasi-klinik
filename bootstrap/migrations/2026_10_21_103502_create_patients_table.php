<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('no_rm', 20)->unique();
            $table->string('nik', 16)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('tempat_lahir', 50);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', '-'])->default('-');
            $table->text('alamat');
            $table->string('no_telp', 20);
            $table->string('email')->nullable();
            $table->string('pekerjaan', 50)->nullable();
            $table->string('agama', 20)->nullable();
            $table->enum('status_pernikahan', ['belum_menikah', 'menikah', 'cerai'])
                  ->nullable()->default('belum_menikah');
            $table->string('nama_penanggung_jawab', 100)->nullable();
            $table->string('no_telp_penanggung_jawab', 20)->nullable();
            $table->text('alergi')->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['nama_lengkap', 'no_telp']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};