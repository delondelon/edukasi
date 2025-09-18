@extends('layouts.app')
@section('title', 'Tambah Mentor')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Tambah Mentor</h4>

    <form action="{{ route('mentor.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Keahlian</label>
            <input type="text" name="keahlian" class="form-control" value="{{ old('keahlian') }}" required>
            @error('keahlian') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak</label>
            <input type="text" name="kontak" class="form-control" value="{{ old('kontak') }}" required>
            @error('kontak') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('mentor.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection