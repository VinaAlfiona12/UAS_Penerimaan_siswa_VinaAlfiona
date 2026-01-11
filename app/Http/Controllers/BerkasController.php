<?php

namespace App\Http\Controllers;

use App\Models\Berkas;
use Illuminate\Http\Request;

class BerkasController extends Controller
{
    public function index()
    {
        $berkas = Berkas::all();
        return view('berkas.index', compact('berkas'));
    }

    public function create()
    {
        return view('berkas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_berkas' => 'required',
            'keterangan' => 'nullable',
        ]);

        Berkas::create($request->all());

        return redirect()->route('berkas.index')
            ->with('success', 'Berkas berhasil ditambahkan');
    }

    public function edit($id)
    {
        $berkas = Berkas::findOrFail($id);
        return view('berkas.edit', compact('berkas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_berkas' => 'required',
            'keterangan' => 'nullable',
        ]);

        $berkas = Berkas::findOrFail($id);
        $berkas->update($request->all());

        return redirect()->route('berkas.index')
            ->with('success', 'Berkas berhasil diperbarui');
    }

    public function destroy($id)
    {
        $berkas = Berkas::findOrFail($id);
        $berkas->delete();

        return redirect()->route('berkas.index')
            ->with('success', 'Berkas berhasil dihapus');
    }
}
