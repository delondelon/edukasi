<?php

namespace App\Http\Controllers;

use App\Models\QuizSoal;
use Illuminate\Http\Request;

class QuizSoalController extends Controller
{
    public function index()
    {
        $quizSoals = QuizSoal::all();
        return view('quiz_soal.index', compact('quizSoals'));
    }

    public function create()
    {
        return view('quiz_soal.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'quiz_id' => 'required|integer',
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'jawaban_ben' => 'required|in:a,b,c,d',
        ]);

        QuizSoal::create($validatedData);

        return redirect()->route('quiz-soal.index')->with('success', 'Soal berhasil ditambahkan!');
    }

    public function edit(QuizSoal $quizSoal)
    {
        return view('quiz_soal.edit', compact('quizSoal'));
    }

    public function update(Request $request, QuizSoal $quizSoal)
    {
        $validatedData = $request->validate([
            'quiz_id' => 'required|integer',
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'jawaban_ben' => 'required|in:a,b,c,d',
        ]);

        $quizSoal->update($validatedData);

        return redirect()->route('quiz-soal.index')->with('success', 'Soal berhasil diperbarui!');
    }

    public function destroy(QuizSoal $quizSoal)
    {
        $quizSoal->delete();
        return redirect()->route('quiz-soal.index')->with('success', 'Soal berhasil dihapus!');
    }
}