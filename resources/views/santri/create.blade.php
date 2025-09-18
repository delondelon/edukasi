@extends('layouts.app')
@section('title', 'Tambah Santri')

@section('content')
<div class="container">
    <div class="container">
        <br>
        <h4 class="mb-3">Tambah Santri</h4>

        <form action="{{ route('santri.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}" required>
                @error('tanggal_lahir') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    @foreach (['Laki-laki', 'Perempuan'] as $jenis_kelamin)
                        <option value="{{ $jenis_kelamin }}" {{ old('jenis_kelamin') == $jenis_kelamin ? 'selected' : '' }}>{{ $jenis_kelamin }}</option>
                    @endforeach
                </select>
                @error('jenis_kelamin') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" required>{{ old('alamat') }}</textarea>
                @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">No. HP</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Prodi Pesantren</label>
                <input type="text" name="prodi_pesantr" class="form-control" value="{{ old('prodi_pesantr') }}" required>
                @error('prodi_pesantr') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('santri.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection