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
        Schema::create('detail_peminjaman', function (Blueprint $table) {

    $table->id(); // Primary key

    // Foreign key ke tabel peminjaman
    $table->unsignedBigInteger('id_peminjaman');

    // Data buku yang dipinjam
    $table->string('nama_buku', 200);
    $table->integer('jumlah');

    $table->timestamps();

    // Relasi ke tabel peminjaman
    $table->foreign('id_peminjaman')
          ->references('id_peminjaman')
          ->on('peminjaman')
          ->onDelete('cascade')
          ->onUpdate('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detailpeminjamen');
    }
};
