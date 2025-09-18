@extends('layouts.app')
@section('title', 'Tambah Data Risiko')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Tambah Data Perilaku Risiko</h4>

    <form action="{{ route('perilaku-risiko.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">ID Santri</label>
            <input type="number" name="santri_id" class="form-control" value="{{ old('santri_id') }}" required>
            @error('santri_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
            @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Risiko</label>
            <input type="text" name="jenis_risiko" class="form-control" value="{{ old('jenis_risiko') }}" required>
            @error('jenis_risiko') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3" required>{{ old('keterangan') }}</textarea>
            @error('keterangan') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Skor Risiko</label>
            <input type="number" name="skor_risiko" class="form-control" value="{{ old('skor_risiko') }}" required>
            @error('skor_risiko') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('perilaku-risiko.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection