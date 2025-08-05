@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Buku</h2>

    <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul_buku" value="{{ $buku->judul_buku }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kategori Buku</label>
            <input type="text" name="kategori_buku" value="{{ $buku->kategori_buku }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Penerbit Buku</label>
            <input type="text" name="penerbit_buku" value="{{ $buku->penerbit_buku }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Pengarang Buku</label>
            <input type="text" name="pengarang_buku" value="{{ $buku->pengarang_buku }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tahun Terbit</label>
            <input type="number" name="tahun_terbit" value="{{ $buku->tahun_terbit }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
