<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Symfony\Contracts\Service\Attribute\Required;

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        return view('tambah_buku');
    }

    // Menyimpan data buku baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:200',
            'penulis' => 'required|string|max:100',
            'jumlah' => 'required|integer',
            'penerbit' => 'required|string|max:100',
            'stok_buku' => 'required|integer',
        ]);

        // Simpan data ke database
        Buku::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'jumlah' => $request->jumlah,
            'penerbit' => $request->penerbit,
            'stok_buku' => $request->stok_buku,
        ]);

        // Redirect ke halaman daftar buku dengan pesan sukses
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // Menampilkan form edit buku
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    // Menyimpan perubahan buku
    public function update(Request $request, $id)
{
    $request->validate([
        'judul' => 'required|string|max:200',
        'penulis' => 'required|string|max:100',
        'tahun' => 'required|integer',
        'penerbit' => 'required|string|max:100',
        'stok_buku' => 'required',
    ]);

    $buku = Buku::findOrFail($id);
    $buku->update($request->all());

    return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui!');
}


    // Menghapus buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}