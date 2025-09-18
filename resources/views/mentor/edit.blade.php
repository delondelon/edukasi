@extends('layouts.app')
@section('title', 'Edit Mentor')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Edit Data Mentor</h4>

    <form action="{{ route('mentor.update', $mentor->mentor_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $mentor->nama) }}" required>
            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Keahlian</label>
            <input type="text" name="keahlian" class="form-control" value="{{ old('keahlian', $mentor->keahlian) }}" required>
            @error('keahlian') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak</label>
            <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $mentor->kontak) }}" required>
            @error('kontak') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-warning">Perbarui Data</button>
        <a href="{{ route('mentor.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection