@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Pesan</h2>

    <form action="{{ route('pesan.update', $pesan->id_pesan) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Pengirim</label>
            <input type="text" name="pengirim" class="form-control" value="{{ $pesan->pengirim }}" required>
        </div>
        <div class="mb-3">
            <label>Penerima</label>
            <input type="text" name="penerima" class="form-control" value="{{ $pesan->penerima }}" required>
        </div>
        <div class="mb-3">
            <label>Judul Pesan</label>
            <input type="text" name="judul_pesan" class="form-control" value="{{ $pesan->judul_pesan }}" required>
        </div>
        <div class="mb-3">
            <label>Isi Pesan</label>
            <textarea name="isi_pesan" class="form-control" required>{{ $pesan->isi_pesan }}</textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="terkirim" {{ $pesan->status == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                <option value="dibaca" {{ $pesan->status == 'dibaca' ? 'selected' : '' }}>Dibaca</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Kirim</label>
            <input type="date" name="tanggal_kirim" class="form-control" value="{{ $pesan->tanggal_kirim }}" required>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('pesan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
