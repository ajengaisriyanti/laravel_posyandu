<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use Illuminate\Http\Request;

class BalitaController extends Controller
{
    // ✅ Tampilkan semua data
    public function index()
    {
        $balitas = Balita::all();
        return view('balita.index', compact('balitas'));
    }

    // ✅ Form tambah
    public function create()
    {
        return view('balita.create');
    }

    // ✅ Simpan data
    public function store(Request $request)
    {
        dd($request->all());
        $request->validate([
            'nama_anak' => 'required',
            'jenis_kelamin' => 'required',
            'nama_orangtua' => 'required',
            'tgl_lahir' => 'required|date',
        ]);

        Balita::create([
            'nama_anak' => $request->nama_anak,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_orangtua' => $request->nama_orangtua,
            'tgl_lahir' => $request->tgl_lahir,
            'user_id' => auth()->id() // otomatis ambil user login
        ]);

        return redirect()->route('balita.index')->with('success', 'Data berhasil ditambahkan');
    }

    // ✅ Form edit
    public function edit($id)
    {
        $balita = Balita::findOrFail($id);
        return view('balita.edit', compact('balita'));
    }

    // ✅ Update data
    public function update(Request $request, $id)
    {
        $balita = Balita::findOrFail($id);

        $request->validate([
            'nama_anak' => 'required',
            'jenis_kelamin' => 'required',
            'nama_orangtua' => 'required',
            'tgl_lahir' => 'required|date',
        ]);

        $balita->update($request->all());

        return redirect()->route('balita.index')->with('success', 'Data berhasil diupdate');
    }

    // ✅ Hapus data
    public function destroy($id)
    {
        $balita = Balita::findOrFail($id);
        $balita->delete();

        return redirect()->route('balita.index')->with('success', 'Data berhasil dihapus');
    }

    // ✅ Detail (opsional)
    public function show($id)
    {
        $balita = Balita::findOrFail($id);
        return view('balita.show', compact('balita'));
    }
}
