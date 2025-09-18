@extends('layouts.app')
@section('title', 'Edit Soal Quiz')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Edit Soal Quiz</h4>

    <form action="{{ route('quiz-soal.update', $quizSoal->soal_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">ID Quiz</label>
            <input type="number" name="quiz_id" class="form-control" value="{{ old('quiz_id', $quizSoal->quiz_id) }}" required>
            @error('quiz_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Pertanyaan</label>
            <textarea name="pertanyaan" class="form-control" rows="3" required>{{ old('pertanyaan', $quizSoal->pertanyaan) }}</textarea>
            @error('pertanyaan') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Opsi A</label>
            <input type="text" name="opsi_a" class="form-control" value="{{ old('opsi_a', $quizSoal->opsi_a) }}" required>
            @error('opsi_a') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Opsi B</label>
            <input type="text" name="opsi_b" class="form-control" value="{{ old('opsi_b', $quizSoal->opsi_b) }}" required>
            @error('opsi_b') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Opsi C</label>
            <input type="text" name="opsi_c" class="form-control" value="{{ old('opsi_c', $quizSoal->opsi_c) }}" required>
            @error('opsi_c') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jawaban Benar</label>
            <select name="jawaban_ben" class="form-select" required>
                <option value="">-- Pilih Jawaban --</option>
                @foreach (['a', 'b', 'c', 'd'] as $jawaban)
                    <option value="{{ $jawaban }}" {{ old('jawaban_ben', $quizSoal->jawaban_ben) == $jawaban ? 'selected' : '' }}>{{ $jawaban }}</option>
                @endforeach
            </select>
            @error('jawaban_ben') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-warning">Perbarui Data</button>
        <a href="{{ route('quiz-soal.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection