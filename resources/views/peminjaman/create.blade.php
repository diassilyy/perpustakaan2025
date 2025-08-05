@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Peminjaman</h2>

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Anggota</label>
            <input type="text" name="nama_anggota" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul_buku" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Peminjaman</label>
            <input type="date" name="tanggal_peminjaman" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Pengembalian</label>
            <input type="date" name="tanggal_pengembalian" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kondisi Saat Dipinjam</label>
            <input type="text" name="kondisi_buku_saat_dipinjam" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kondisi Saat Dikembalikan</label>
            <input type="text" name="kondisi_buku_saat_dikembalikan" class="form-control">
        </div>
        <div class="mb-3">
            <label>Denda</label>
            <input type="number" name="denda" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
