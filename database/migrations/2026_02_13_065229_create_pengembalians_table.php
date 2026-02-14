<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            
            $table->id('id_pengembalian'); // primary key

            // Foreign key ke peminjaman
            $table->unsignedBigInteger('id_peminjaman');

            // Tanggal pengembalian
            $table->date('tgl_kembali'); // tanggal sebenarnya dikembalikan

            // Denda jika terlambat (optional)
            $table->decimal('denda', 10, 2)->default(0);

            // Status pengembalian
            // 0 = belum lunas / belum dikonfirmasi
            // 1 = selesai / sudah dikembalikan
            $table->boolean('status')->default(0);

            $table->timestamps();

            // Relasi ke tabel peminjaman
            $table->foreign('id_peminjaman')
                  ->references('id_peminjaman')
                  ->on('peminjaman')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
