<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f5f5f5; }
        h2 { color: #2c3e50; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select { width: 300px; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 20px; padding: 10px 20px; background-color: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #1e8449; }
        .error { color: red; margin-bottom: 20px; }
        a { text-decoration: none; color: #3498db; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>Tambah Anggota Baru</h2>
<a href="{{ route('anggota.index') }}">← Kembali ke Daftar Anggota</a>

<!-- Tampilkan error validasi -->
@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('anggota.store') }}" method="POST">
    @csrf

    <label>Nama:</label>
    <input type="text" name="nama" value="{{ old('nama') }}" required>

    <label>Email:</label>
    <input type="email" name="email" value="{{ old('email') }}" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <label>Alamat:</label>
    <input type="text" name="alamat" value="{{ old('alamat') }}">

    <label>No Telepon:</label>
    <input type="text" name="no_telp" value="{{ old('no_telp') }}">

    <label>Status Aktif:</label>
    <select name="status_aktif">
        <option value="1" selected>Aktif</option>
        <option value="0">Tidak Aktif</option>
    </select>

    <button type="submit">Simpan Anggota</button>
</form>

</body>
</html>