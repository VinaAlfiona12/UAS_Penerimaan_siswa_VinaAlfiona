<?php

namespace App\Http\Controllers;

use App\Models\CalonSiswa;
use Illuminate\Http\Request;

class CalonSiswaController extends Controller
{
    public function index()
    {
        $calon_siswa = CalonSiswa::all();
        return view('calon_siswa.index', compact('calon_siswa'));
    }

    public function create()
    {
        return view('calon_siswa.create');
    }

    public function store(Request $request)
    {
        CalonSiswa::create($request->all());
        return redirect()->route('calon_siswa.index');
    }

    public function edit($id)
    {
        $calon_siswa = CalonSiswa::findOrFail($id);
        return view('calon_siswa.edit', compact('calon_siswa'));
    }

    public function update(Request $request, $id)
    {
        $calon_siswa = CalonSiswa::findOrFail($id);
        $calon_siswa->update($request->all());

        return redirect()->route('calon_siswa.index');
    }

    public function destroy($id)
    {
        $calon_siswa = CalonSiswa::findOrFail($id);
        $calon_siswa->delete();

        return redirect()->route('calon_siswa.index');
    }
}
