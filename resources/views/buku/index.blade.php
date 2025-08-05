@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Buku</h2>

    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">+ Tambah Buku</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penerbit</th>
                <th>Pengarang</th>
                <th>Tahun Terbit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($buku as $item)
            <tr>
                <td>{{ $item->id_buku }}</td>
                <td>{{ $item->judul_buku }}</td>
                <td>{{ $item->kategori_buku }}</td>
                <td>{{ $item->penerbit_buku }}</td>
                <td>{{ $item->pengarang_buku }}</td>
                <td>{{ $item->tahun_terbit }}</td>
                <td>
                    <a href="{{ route('buku.edit', $item->id_buku) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('buku.destroy', $item->id_buku) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Yakin hapus buku ini?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
