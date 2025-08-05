<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbits = Penerbit::all();
        return view('penerbit.index', compact('penerbits'));
    }

    public function create()
    {
        return view('penerbit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_penerbit' => 'required|unique:penerbit,kode_penerbit',
            'nama_penerbit' => 'required',
            'verif_penerbit' => 'required',
        ]);

        Penerbit::create([
            'kode_penerbit' => $request->kode_penerbit,
            'nama_penerbit' => $request->nama_penerbit,
            'verif_penerbit' => $request->verif_penerbit,
        ]);

        return redirect()->route('penerbit.index')->with('success', 'Data penerbit buku telah berhasil disimpan');
    }

    public function edit($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        return view('penerbit.edit', compant('penerbit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_penerbit' => 'required',
            'nama_penerbit' => 'required',
            'verif_penerbit' => 'required',
        ]);

        $penerbit = Penerbit::findOrFail($id);
        $penerbit->update([
            'kode_penerbit' => $request->kode_penerbit,
            'nama_penerbit' => $request->nama_penerbit,
            'verif_penerbit' => $request->verif_penerbit,
        ]);

        return redirect()->route('penerbit.index')->with('success', 'Data penerbit buku telah berhasil diperbaharui');
    }

    public function destory($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        $penerbit->delete();

        return redirect()->route('penerbit.index')->with('success', 'Data penerbit buku telah berhasil dihapus');
    }
}
