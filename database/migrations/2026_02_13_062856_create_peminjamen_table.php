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
        Schema::create('peminjaman', function (Blueprint $table) {

    // Primary Key
    $table->id('id_peminjaman');

    // Foreign Key ke tabel anggota
    $table->unsignedBigInteger('id_anggota');

    // Data peminjaman
    $table->string('nama_buku', 200);
    $table->integer('jumlah');
    $table->date('tgl_pinjam');
    $table->date('tgl_kembali');

    // Status
    // 0 = dipinjam
    // 1 = kembali
    $table->boolean('status')->default(0);

    $table->timestamps();

    // Relasi ke tabel anggota
    $table->foreign('id_anggota')
          ->references('id_anggota') // harus sama dengan PK di tabel anggota
          ->on('anggota')
          ->onDelete('cascade')
          ->onUpdate('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
