<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DaftarTugas;

class DaftarTugasController extends Controller
{
    public function index()
    {
        $daftarTugas = DaftarTugas::with('tugas')->get();
        return view('tugas.index', compact('daftarTugas'));
    }

    public function create()
    {
        return view('tugas.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required']);
        DaftarTugas::create(['nama' => $request->nama]);
        return redirect()->route('daftar.index');
    }

    public function edit($id)
    {
        $daftar = DaftarTugas::findOrFail($id);
        return view('tugas.edit', compact('daftar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required']);
        $daftar = DaftarTugas::findOrFail($id);
        $daftar->update(['nama' => $request->nama]);
        return redirect()->route('daftar.index');
    }

    public function destroy($id)
    {
        DaftarTugas::findOrFail($id)->delete();
        return redirect()->route('daftar.index');
    }
}
