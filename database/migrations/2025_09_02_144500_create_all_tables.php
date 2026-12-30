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
        // =========================
        // Tabel User
        // =========================
        Schema::create('user', function (Blueprint $table) {
            $table->id('id_user');
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->string('nama_lengkap', 100);
            $table->string('email', 100)->unique();
            $table->enum('role', ['admin', 'dosen', 'mahasiswa']);
            $table->timestamps();
        });

        // =========================
        // Tabel Matakuliah
        // =========================
        Schema::create('matakuliah', function (Blueprint $table) {
            $table->string('kode_mk', 10)->primary();
            $table->string('nama_mk', 100);
            $table->unsignedTinyInteger('sks');
            $table->timestamps();
        });

        // =========================
        // Tabel KRS
        // =========================
        Schema::create('krs', function (Blueprint $table) {
            $table->bigIncrements('id_krs');

            $table->string('username', 50);           // relasi ke user
            $table->string('kode_mk', 10);            // relasi ke matakuliah
            $table->unsignedTinyInteger('sks');       // jumlah SKS
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->timestamp('tanggal_pengajuan')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('username')->references('username')->on('user')->onDelete('cascade');
            $table->foreign('kode_mk')->references('kode_mk')->on('matakuliah')->onDelete('cascade');
        });

        // =========================
        // Tabel Sessions (opsional, untuk Laravel default session)
        // =========================
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // =========================
        // Tabel Cache (opsional)
        // =========================
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        // =========================
        // Tabel Cache Locks (opsional)
        // =========================
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krs');
        Schema::dropIfExists('matakuliah');
        Schema::dropIfExists('user');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
