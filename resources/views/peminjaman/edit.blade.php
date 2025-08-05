@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Data Peminjaman</h2>

    <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Anggota</label>
            <input type="text" name="nama_anggota" class="form-control" value="{{ $peminjaman->nama_anggota }}" required>
        </div>

        <div class="mb-3">
            <label>Judul Buku</label>
            <input type="text" name="judul_buku" class="form-control" value="{{ $peminjaman->judul_buku }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Peminjaman</label>
            <input type="date" name="tanggal_peminjaman" class="form-control" value="{{ $peminjaman->tanggal_peminjaman }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Pengembalian</label>
            <input type="date" name="tanggal_pengembalian" class="form-control" value="{{ $peminjaman->tanggal_pengembalian }}" required>
        </div>

        <div class="mb-3">
            <label>Kondisi Buku Saat Dipinjam</label>
            <input type="text" name="kondisi_buku_saat_dipinjam" class="form-control" value="{{ $peminjaman->kondisi_buku_saat_dipinjam }}" required>
        </div>

        <div class="mb-3">
            <label>Kondisi Buku Saat Dikembalikan</label>
            <input type="text" name="kondisi_buku_saat_dikembalikan" class="form-control" value="{{ $peminjaman->kondisi_buku_saat_dikembalikan }}">
        </div>

        <div class="mb-3">
            <label>Denda</label>
            <input type="number" name="denda" class="form-control" value="{{ $peminjaman->denda }}">
        </div>

        <button type="submit" class="btn btn-primary">Update Data</button>
    </form>
</div>
@endsection
