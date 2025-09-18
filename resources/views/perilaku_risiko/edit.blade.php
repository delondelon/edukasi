@extends('layouts.app')
@section('title', 'Edit Data Risiko')

@section('content')
<div class="container">
    <br>
    <h4 class="mb-3">Edit Data Perilaku Risiko</h4>

    <form action="{{ route('perilaku-risiko.update', $perilakuRisiko->risiko_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">ID Santri</label>
            <input type="number" name="santri_id" class="form-control" value="{{ old('santri_id', $perilakuRisiko->santri_id) }}" required>
            @error('santri_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $perilakuRisiko->tanggal) }}" required>
            @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Risiko</label>
            <input type="text" name="jenis_risiko" class="form-control" value="{{ old('jenis_risiko', $perilakuRisiko->jenis_risiko) }}" required>
            @error('jenis_risiko') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3" required>{{ old('keterangan', $perilakuRisiko->keterangan) }}</textarea>
            @error('keterangan') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        
        <div class="mb-3">
            <label class="form-label">Skor Risiko</label>
            <input type="number" name="skor_risiko" class="form-control" value="{{ old('skor_risiko', $perilakuRisiko->skor_risiko) }}" required>
            @error('skor_risiko') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-warning">Perbarui Data</button>
        <a href="{{ route('perilaku-risiko.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection