<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Nama tabel (karena bukan bentuk jamak default Laravel)
    protected $table = 'peminjaman';

    // Primary key custom
    protected $primaryKey = 'id_peminjaman';

    // Karena primary key bukan "id"
    public $incrementing = true;
    protected $keyType = 'int';

    // Field yang boleh diisi (mass assignment)
    protected $fillable = [
        'id_anggota',
        'nama_buku',
        'jumlah',
        'tgl_pinjam',
        'tgl_kembali',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    // Relasi ke model Anggota
    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota', 'id_anggota');
    }
}

