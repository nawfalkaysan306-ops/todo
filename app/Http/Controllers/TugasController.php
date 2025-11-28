<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tugas;

class TugasController extends Controller
{
    public function semua()
    {
        $semuaTugas = Tugas::with('daftar')
            ->orderBy('selesai', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tugas.semua', compact('semuaTugas'));
    }

    public function store(Request $request, $daftarId)
    {
        $request->validate(['nama' => 'required']);

        Tugas::create([
            'daftar_tugas_id' => $daftarId,
            'nama' => $request->nama
        ]);

        return back();
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required']);
        $tugas = Tugas::findOrFail($id);
        $tugas->update(['nama' => $request->nama]);

        return back();
    }

    public function destroy($id)
    {
        Tugas::findOrFail($id)->delete();
        return back();
    }

    public function selesai($id)
    {
        $tugas = Tugas::findOrFail($id);
        $tugas->update(['selesai' => true]);
        return back();
    }
}
