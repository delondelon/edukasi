@extends('layouts.app')
@section('title', 'Edit Materi')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Edit Data Materi</h4>

    <form action="{{ route('materi.update', $materi->materi_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $materi->judul) }}" required>
            @error('judul') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required>{{ old('deskripsi', $materi->deskripsi) }}</textarea>
            @error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">File URL</label>
            <input type="text" name="file_url" class="form-control" value="{{ old('file_url', $materi->file_url) }}" required>
            @error('file_url') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tipe Materi</label>
            <select name="tipe_materi" class="form-select" required>
                <option value="">-- Pilih Tipe --</option>
                @foreach (['video', 'dokumen', 'audio'] as $tipe)
                    <option value="{{ $tipe }}" {{ old('tipe_materi', $materi->tipe_materi) == $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
                @endforeach
            </select>
            @error('tipe_materi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-warning">Perbarui Data</button>
        <a href="{{ route('materi.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection