@extends('layouts.app')
@section('content')
<div class="container">
    <br>
    <h4>Daftar Soal Quiz</h4>
    <a href="{{ route('quiz-soal.create') }}" class="btn btn-primary mb-3">Tambah Soal</a>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th style="text-align: center">ID Soal</th>
                <th style="text-align: center">ID Quiz</th>
                <th>Pertanyaan</th>
                <th>Opsi A</th>
                <th>Jawaban Benar</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quizSoals as $soal)
            <tr>
                <td class="text-center">{{ $soal->soal_id }}</td>
                <td class="text-center">{{ $soal->quiz_id }}</td>
                <td>{{ $soal->pertanyaan }}</td>
                <td>{{ $soal->opsi_a }}</td>
                <td>{{ $soal->jawaban_ben }}</td>
                <td class="text-center">
                    <a href="{{ route('quiz-soal.edit', $soal->soal_id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('quiz-soal.destroy', $soal->soal_id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus soal ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection