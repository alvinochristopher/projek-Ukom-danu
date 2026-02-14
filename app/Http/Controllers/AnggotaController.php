<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    // Tampilkan daftar anggota
    public function index()
    {
        $anggota = Anggota::all();
        return view('anggota.index', compact('anggota'));
    }

    // Form tambah anggota
    public function create()
    {
        return view('anggota.create');
    }

    // Simpan anggota baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:300',
            'email' => 'required|email|unique:anggota,email',
            'password' => 'required|string|min:4',
            'alamat' => 'nullable|string|max:200',
            'no_telp' => 'nullable|string|max:15',
            'status_aktif' => 'nullable|boolean',
        ]);

        Anggota::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'status_aktif' => $request->status_aktif ?? 1
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan!');
    }

    // Form edit anggota
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    // Update data anggota
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:300',
            'email' => 'required|email|unique:anggota,email,' . $id . ',model_anggota',
            'password' => 'nullable|string|min:4',
            'alamat' => 'nullable|string|max:200',
            'no_telp' => 'nullable|string|max:15',
            'status_aktif' => 'nullable|boolean',
        ]);

        $anggota->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => $request->password ? bcrypt($request->password) : $anggota->password,
            'alamat' => $request->alamat,
            'no_telp' => $request->no_telp,
            'status_aktif' => $request->status_aktif ?? 1
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    // Hapus anggota
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');
    }

    // Optional: Detail anggota
    public function show($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.show', compact('anggota'));
    }
}
