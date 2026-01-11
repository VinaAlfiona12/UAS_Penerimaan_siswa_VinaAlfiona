<?php

namespace App\Http\Controllers;

use App\Models\NilaiSeleksi;
use Illuminate\Http\Request;

class NilaiSeleksiController extends Controller
{
    public function index()
    {
        $nilaiSeleksi = NilaiSeleksi::all();
        return view('nilai_seleksi.index', compact('nilaiSeleksi'));
    }

    public function create()
    {
        return view('nilai_seleksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|integer',
            'nilai_rapor'    => 'required|numeric',
            'nilai_tes'      => 'required|numeric',
            'nilai_akhir'    => 'required|numeric',
        ]);

        NilaiSeleksi::create([
            'pendaftaran_id' => $request->pendaftaran_id,
            'nilai_rapor'    => $request->nilai_rapor,
            'nilai_tes'      => $request->nilai_tes,
            'nilai_akhir'    => $request->nilai_akhir,
        ]);

        return redirect()->route('nilai_seleksi.index')
                         ->with('success', 'Nilai seleksi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $nilaiSeleksi = NilaiSeleksi::findOrFail($id);
        return view('nilai_seleksi.edit', compact('nilaiSeleksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pendaftaran_id' => 'required|integer',
            'nilai_rapor'    => 'required|numeric',
            'nilai_tes'      => 'required|numeric',
            'nilai_akhir'    => 'required|numeric',
        ]);

        $nilaiSeleksi = NilaiSeleksi::findOrFail($id);
        $nilaiSeleksi->update($request->only([
            'pendaftaran_id',
            'nilai_rapor',
            'nilai_tes',
            'nilai_akhir'
        ]));

        return redirect()->route('nilai_seleksi.index')
                         ->with('success', 'Nilai seleksi berhasil diupdate');
    }

    public function destroy($id)
    {
        NilaiSeleksi::findOrFail($id)->delete();
        return redirect()->route('nilai_seleksi.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}
