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
        Schema::create('kompetensi_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->foreignId('kompetensi_id')->constrained('kompetensi')->restrictOnDelete();
            $table->unsignedTinyInteger('tingkat_saat_ini')->nullable();
            $table->unsignedTinyInteger('tingkat_dibutuhkan')->nullable();
            $table->date('dinilai_pada')->nullable();
            $table->timestamps();

            $table->unique(['karyawan_id', 'kompetensi_id'], 'kompetensi_karyawan_unique');
        });

        Schema::create('penilaian_kompetensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->restrictOnDelete();
            $table->foreignId('kompetensi_id')->constrained('kompetensi')->restrictOnDelete();
            $table->foreignId('penilai_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('tingkat');
            $table->text('catatan')->nullable();
            $table->timestamp('dinilai_pada')->useCurrent();
            $table->timestamps();

            $table->index(['karyawan_id', 'kompetensi_id', 'dinilai_pada'], 'penilaian_karyawan_kompetensi_tanggal_idx');
        });

        Schema::create('analisis_kebutuhan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->restrictOnDelete();
            $table->foreignId('kompetensi_id')->constrained('kompetensi')->restrictOnDelete();
            $table->foreignId('pelatihan_id')->nullable()->constrained('pelatihan')->nullOnDelete();
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('prioritas', 24)->default('sedang');
            $table->string('status', 32)->default('teridentifikasi');
            $table->text('kesenjangan')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->timestamps();

            $table->index(['karyawan_id', 'status'], 'analisis_karyawan_status_idx');
        });

        Schema::create('rencana_pengembangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->restrictOnDelete();
            $table->foreignId('kompetensi_id')->constrained('kompetensi')->restrictOnDelete();
            $table->foreignId('pelatihan_id')->nullable()->constrained('pelatihan')->nullOnDelete();
            $table->string('target_kompetensi', 255);
            $table->date('mulai_pada')->nullable();
            $table->date('target_selesai_pada')->nullable();
            $table->unsignedTinyInteger('progres')->default(0);
            $table->string('status', 32)->default('direncanakan');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['karyawan_id', 'status'], 'rencana_karyawan_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rencana_pengembangan');
        Schema::dropIfExists('analisis_kebutuhan');
        Schema::dropIfExists('penilaian_kompetensi');
        Schema::dropIfExists('kompetensi_karyawan');
    }
};
