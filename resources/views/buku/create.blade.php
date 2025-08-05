@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Buku Baru</h2>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul_buku" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kategori Buku</label>
            <input type="text" name="kategori_buku" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Penerbit Buku</label>
            <input type="text" name="penerbit_buku" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Pengarang Buku</label>
            <input type="text" name="pengarang_buku" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
