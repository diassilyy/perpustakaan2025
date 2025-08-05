@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Buku</h2>

    <p><strong>Judul:</strong> {{ $buku->judul_buku }}</p>
    <p><strong>Kategori:</strong> {{ $buku->kategori_buku }}</p>
    <p><strong>Penerbit:</strong> {{ $buku->penerbit_buku }}</p>
    <p><strong>Pengarang:</strong> {{ $buku->pengarang_buku }}</p>
    <p><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</p>

    <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection