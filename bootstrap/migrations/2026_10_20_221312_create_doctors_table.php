<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('poliklinik_id')->nullable()
                  ->constrained('poliklinik')->nullOnDelete();
            $table->string('sip_number', 50)->unique();
            $table->string('spesialisasi', 100);
            $table->json('jadwal_praktik')->nullable();
            $table->decimal('biaya_konsultasi', 12, 2)->default(0);
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('spesialisasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};