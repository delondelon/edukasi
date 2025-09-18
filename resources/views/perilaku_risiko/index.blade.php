@extends('layouts.app')
@section('content')
<div class="container">
    <br>
    <h4>Daftar Perilaku Risiko</h4>
    <a href="{{ route('perilaku-risiko.create') }}" class="btn btn-primary mb-3">Tambah Data Risiko</a>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th style="text-align: center">ID Risiko</th>
                <th style="text-align: center">ID Santri</th>
                <th>Tanggal</th>
                <th>Jenis Risiko</th>
                <th>Skor Risiko</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perilakuRisikos as $risiko)
            <tr>
                <td class="text-center">{{ $risiko->risiko_id }}</td>
                <td class="text-center">{{ $risiko->santri_id }}</td>
                <td>{{ $risiko->tanggal }}</td>
                <td>{{ $risiko->jenis_risiko }}</td>
                <td>{{ $risiko->skor_risiko }}</td>
                <td class="text-center">
                    <a href="{{ route('perilaku-risiko.edit', $risiko->risiko_id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('perilaku-risiko.destroy', $risiko->risiko_id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus data risiko ini?')">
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