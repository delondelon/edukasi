<?php

namespace App\Http\Controllers;

use App\Models\PerilakuRisiko;
use Illuminate\Http\Request;

class PerilakuRisikoController extends Controller
{
    public function index()
    {
        $perilakuRisikos = PerilakuRisiko::all();
        return view('perilaku_risiko.index', compact('perilakuRisikos'));
    }

    public function create()
    {
        return view('perilaku_risiko.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'santri_id' => 'required|integer',
            'tanggal' => 'required|date',
            'jenis_risiko' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'skor_risiko' => 'required|integer',
        ]);

        PerilakuRisiko::create($validatedData);

        return redirect()->route('perilaku-risiko.index')->with('success', 'Data perilaku risiko berhasil ditambahkan!');
    }

    public function edit(PerilakuRisiko $perilakuRisiko)
    {
        return view('perilaku_risiko.edit', compact('perilakuRisiko'));
    }

    public function update(Request $request, PerilakuRisiko $perilakuRisiko)
    {
        $validatedData = $request->validate([
            'santri_id' => 'required|integer',
            'tanggal' => 'required|date',
            'jenis_risiko' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'skor_risiko' => 'required|integer',
        ]);

        $perilakuRisiko->update($validatedData);

        return redirect()->route('perilaku-risiko.index')->with('success', 'Data perilaku risiko berhasil diperbarui!');
    }

    public function destroy(PerilakuRisiko $perilakuRisiko)
    {
        $perilakuRisiko->delete();
        return redirect()->route('perilaku-risiko.index')->with('success', 'Data perilaku risiko berhasil dihapus!');
    }
}