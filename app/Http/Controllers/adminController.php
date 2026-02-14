<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class AdminController extends Controller
{
    public function index()
    {
        // Hitung jumlah masing-masing
        $totalAnggota = Anggota::count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();

        return view('admin.dashboard', compact(
            'totalAnggota',
            'totalBuku',
            'totalPeminjaman',
            'totalPengembalian'
        ));
    }
}