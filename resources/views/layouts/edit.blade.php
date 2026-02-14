@extends('layouts.app')

@section('content')
<h1>Edit Buku</h1>

<form action="{{ route('buku.update', $buku->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul:</label><br>
    <input type="text" name="judul" value="{{ $buku->judul }}" required><br>

    <label>Penulis:</label><br>
    <input type="text" name="penulis" value="{{ $buku->penulis }}" required><br>

    <label>Tahun:</label><br>
    <input type="number" name="tahun" value="{{ $buku->tahun }}" required><br>

    <label>Penerbit:</label><br>
    <input type="text" name="penerbit" value="{{ $buku->penerbit }}" required><br><br>

    <button type="submit">Update</button>
</form>
@endsection
