@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Pesan</h2>

    <form action="{{ route('pesan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Pengirim</label>
            <input type="text" name="pengirim" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Penerima</label>
            <input type="text" name="penerima" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Judul Pesan</label>
            <input type="text" name="judul_pesan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Isi Pesan</label>
            <textarea name="isi_pesan" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="terkirim">Terkirim</option>
                <option value="dibaca">Dibaca</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Kirim</label>
            <input type="date" name="tanggal_kirim" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pesan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
