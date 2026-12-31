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
        Schema::create('pelatihan', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->foreignId('kategori_pelatihan_id')->constrained('kategori_pelatihan')->restrictOnDelete();
            $table->foreignId('jenis_pelatihan_id')->constrained('jenis_pelatihan')->restrictOnDelete();
            $table->text('deskripsi')->nullable();
            $table->text('tujuan')->nullable();
            $table->unsignedSmallInteger('durasi_jam')->nullable();
            $table->string('status', 32)->default('draft')->index();
            $table->timestamps();
        });

        Schema::create('jadwal_pelatihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelatihan_id')->constrained('pelatihan')->restrictOnDelete();
            $table->foreignId('instruktur_id')->nullable()->constrained('instruktur')->nullOnDelete();
            $table->foreignId('lokasi_pelatihan_id')->nullable()->constrained('lokasi_pelatihan')->nullOnDelete();
            $table->dateTime('mulai_pada');
            $table->dateTime('selesai_pada');
            $table->unsignedSmallInteger('kuota');
            $table->string('metode', 32)->default('tatap_muka');
            $table->string('status', 32)->default('terjadwal');
            $table->timestamps();

            $table->index(['status', 'mulai_pada'], 'jadwal_status_mulai_idx');
        });

        Schema::create('pengajuan_pelatihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_pelatihan_id')->constrained('jadwal_pelatihan')->restrictOnDelete();
            $table->foreignId('karyawan_id')->constrained('karyawan')->restrictOnDelete();
            $table->string('status', 32)->default('diajukan');
            $table->text('alasan')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['jadwal_pelatihan_id', 'karyawan_id'], 'pengajuan_jadwal_karyawan_unique');
            $table->index(['status', 'created_at'], 'pengajuan_status_created_idx');
        });

        Schema::create('persetujuan_pelatihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_pelatihan_id')->constrained('pengajuan_pelatihan')->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tahap', 32);
            $table->string('aksi', 32);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['pengajuan_pelatihan_id', 'created_at'], 'persetujuan_pengajuan_created_idx');
        });

        Schema::create('peserta_pelatihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_pelatihan_id')->unique()->constrained('pengajuan_pelatihan')->restrictOnDelete();
            $table->string('status', 32)->default('terdaftar');
            $table->timestamp('terdaftar_pada')->useCurrent();
            $table->timestamps();
        });

        Schema::create('presensi_pelatihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_pelatihan_id')->constrained('peserta_pelatihan')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('status', 24);
            $table->time('waktu_masuk')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['peserta_pelatihan_id', 'tanggal'], 'presensi_peserta_tanggal_unique');
        });

        Schema::create('hasil_pelatihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_pelatihan_id')->unique()->constrained('peserta_pelatihan')->cascadeOnDelete();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->string('status_kelulusan', 24)->nullable();
            $table->string('nomor_sertifikat')->nullable()->unique();
            $table->string('file_sertifikat')->nullable();
            $table->timestamp('sertifikat_diterbitkan_pada')->nullable();
            $table->text('evaluasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_pelatihan');
        Schema::dropIfExists('presensi_pelatihan');
        Schema::dropIfExists('peserta_pelatihan');
        Schema::dropIfExists('persetujuan_pelatihan');
        Schema::dropIfExists('pengajuan_pelatihan');
        Schema::dropIfExists('jadwal_pelatihan');
        Schema::dropIfExists('pelatihan');
    }
};
