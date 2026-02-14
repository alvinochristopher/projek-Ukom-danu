<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f5f5f5; }
        h2 { color: #2c3e50; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select { width: 300px; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { margin-top: 20px; padding: 10px 20px; background-color: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #2980b9; }
        .error { color: red; margin-bottom: 20px; }
        a { text-decoration: none; color: #3498db; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h2>Tambah Buku Baru</h2>
<a href="{{ route('buku.index') }}">← Kembali ke Daftar Buku</a>

<!-- Tampilkan error validasi jika ada -->
@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('buku.store') }}" method="POST">
    @csrf

    <label>Judul Buku:</label>
    <input type="text" name="judul" value="{{ old('judul') }}" required>

    <label>Penulis:</label>
    <input type="text" name="penulis" value="{{ old('penulis') }}" required>

    <label>Jumlah:</label>
    <input type="text" name="jumlah" value="{{ old('jumlah') }}" required>

    <label>Penerbit:</label>
    <input type="text" name="penerbit" value="{{ old('penerbit') }}" required>

    <label>Stok_buku:</label>
    <input type="number" name="stok_buku" value="{{ old('stok_buku') }}" required min="1">

    <button type="submit">Simpan Buku</button>
</form>

</body>
</html>
