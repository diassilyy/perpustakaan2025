@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Daftar Pesan</h2>
        <a href="{{ route('pesan.create') }}" class="btn btn-primary mb-3">Tambah Pesan</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pengirim</th>
                    <th>Penerima</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesans as $pesan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pesan->pengirim }}</td>
                        <td>{{ $pesan->penerima }}</td>
                        <td>{{ $pesan->judul_pesan }}</td>
                        <td>{{ $pesan->status }}</td>
                        <td>{{ $pesan->tanggal_kirim }}</td>
                        <td>
                            <a href="{{ route('pesan.edit', $pesan->id_pesan) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('pesan.destroy', $pesan->id_pesan) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
