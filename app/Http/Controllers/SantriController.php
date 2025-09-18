<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Http\Request;

class SantriController extends Controller
{
    /**
     * Menampilkan daftar semua santri.
     */
    public function index()
    {
        $santris = Santri::all();
        return view('santri.index', compact('santris'));
    }

    /**
     * Menampilkan formulir untuk membuat santri baru.
     */
    public function create()
    {
        return view('santri.create');
    }

    /**
     * Menyimpan data santri baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'prodi_pesantr' => 'required|string|max:255',
        ]);

        Santri::create($validatedData);

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil ditambahkan!');
    }

    /**
     * Menampilkan formulir untuk mengedit data santri.
     */
    public function edit(Santri $santri)
    {
        return view('santri.edit', compact('santri'));
    }

    /**
     * Memperbarui data santri di database.
     */
    public function update(Request $request, Santri $santri)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'prodi_pesantr' => 'required|string|max:255',
        ]);

        $santri->update($validatedData);

        return redirect()->route('santri.index')->with('success', 'Data santri berhasil diperbarui!');
    }

    /**
     * Menghapus data santri dari database.
     */
    public function destroy(Santri $santri)
    {
        $santri->delete();
        return redirect()->route('santri.index')->with('success', 'Data santri berhasil dihapus!');
    }
}