<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::all();
        return view('materi.index', compact('materis'));
    }

    public function create()
    {
        return view('materi.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file_url' => 'required|string|max:255',
            'tipe_materi' => 'required|in:video,dokumen,audio',
        ]);

        Materi::create($validatedData);

        return redirect()->route('materi.index')->with('success', 'Data materi berhasil ditambahkan!');
    }

    public function edit(Materi $materi)
    {
        return view('materi.edit', compact('materi'));
    }

    public function update(Request $request, Materi $materi)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file_url' => 'required|string|max:255',
            'tipe_materi' => 'required|in:video,dokumen,audio',
        ]);

        $materi->update($validatedData);

        return redirect()->route('materi.index')->with('success', 'Data materi berhasil diperbarui!');
    }

    public function destroy(Materi $materi)
    {
        $materi->delete();
        return redirect()->route('materi.index')->with('success', 'Data materi berhasil dihapus!');
    }
}