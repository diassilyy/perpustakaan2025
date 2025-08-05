@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Peminjaman</h2>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mb-3">Tambah Peminjaman</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Kondisi Pinjam</th>
                <th>Kondisi Kembali</th>
                <th>Denda</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($peminjaman as $data)
                <tr>
                    <td>{{ $data->nama_anggota }}</td>
                    <td>{{ $data->judul_buku }}</td>
                    <td>{{ $data->tanggal_peminjaman }}</td>
                    <td>{{ $data->tanggal_pengembalian }}</td>
                    <td>{{ $data->kondisi_buku_saat_dipinjam }}</td>
                    <td>{{ $data->kondisi_buku_saat_dikembalikan }}</td>
                    <td>{{ $data->denda }}</td>
                    <td>
                        <a href="{{ route('peminjaman.edit', $data->id_peminjaman) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('peminjaman.destroy', $data->id_peminjaman) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
