<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PesanController extends Controller
{
    public function index()
    {
        $pesan = Pesan::all();
        return view('pesan.index', compact('pesan'));
    }

    public function create()
    {
        return view('pesan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'penerima' => 'required',
            'pengirim' => 'required',
            'judul_pesan' => 'required',
            'isi_pesan' => 'required',
            'status' => 'required',
            'tanggal_kirim' => 'required|date',
        ]);

        Pesan::create($request->all());

        return redirect()->route('pesan.index')->with('success', 'Pesan berhasil dikirim.');
    }

    public function show($id)
    {
        $pesan = Pesan::findOrFail($id);
        return view('pesan.show', compact('pesan'));
    }

    public function edit($id)
    {
        $pesan = Pesan::findOrFail($id);
        return view('pesan.edit', compact('pesan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'penerima' => 'required',
            'pengirim' => 'required',
            'judul_pesan' => 'required',
            'isi_pesan' => 'required',
            'status' => 'required',
            'tanggal_kirim' => 'required|date',
        ]);

        $pesan = Pesan::findOrFail($id);
        $pesan->update($request->all());

        return redirect()->route('pesan.index')->with('success', 'Pesan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pesan = Pesan::findOrFail($id);
        $pesan->delete();

        return redirect()->route('pesan.index')->with('success', 'Pesan berhasil dihapus.');
    }
}