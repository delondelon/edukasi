<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = Mentor::all();
        return view('mentor.index', compact('mentors'));
    }

    public function create()
    {
        return view('mentor.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'keahlian' => 'required|string|max:100',
            'kontak' => 'required|string|max:50',
        ]);

        Mentor::create($validatedData);

        return redirect()->route('mentor.index')->with('success', 'Data mentor berhasil ditambahkan!');
    }

    public function edit(Mentor $mentor)
    {
        return view('mentor.edit', compact('mentor'));
    }

    public function update(Request $request, Mentor $mentor)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:100',
            'keahlian' => 'required|string|max:100',
            'kontak' => 'required|string|max:50',
        ]);

        $mentor->update($validatedData);

        return redirect()->route('mentor.index')->with('success', 'Data mentor berhasil diperbarui!');
    }

    public function destroy(Mentor $mentor)
    {
        $mentor->delete();
        return redirect()->route('mentor.index')->with('success', 'Data mentor berhasil dihapus!');
    }
}