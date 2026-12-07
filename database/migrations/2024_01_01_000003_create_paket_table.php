<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paket', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_penghuni');
            $table->string('ekspedisi', 50);
            $table->string('no_resi', 100)->unique();
            $table->string('lokasi_rak', 50);
            $table->dateTime('tgl_datang');
            $table->dateTime('tgl_ambil')->nullable();
            $table->enum('status', ['belum', 'sudah'])->default('belum');
            $table->string('nama_pengambil', 100)->nullable();
            $table->timestamps();

            // restrict: penghuni yang masih punya riwayat paket tidak bisa terhapus tanpa sengaja
            $table->foreign('id_penghuni')->references('id')->on('penghuni')->restrictOnDelete();
            $table->index(['status', 'tgl_datang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket');
    }
};
