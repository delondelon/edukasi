@extends('layouts.app')
@section('content')
<div class="container">
    <br>
    <h4>Daftar Materi</h4>
    <a href="{{ route('materi.create') }}" class="btn btn-primary mb-3">Tambah Materi</a>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th style="text-align: center">ID</th>
                <th>Judul</th>
                <th>Tipe Materi</th>
                <th>File URL</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materis as $materi)
            <tr>
                <td class="text-center">{{ $materi->materi_id }}</td>
                <td>{{ $materi->judul }}</td>
                <td>{{ $materi->tipe_materi }}</td>
                <td><a href="{{ $materi->file_url }}" target="_blank">Lihat File</a></td>
                <td class="text-center">
                    <a href="{{ route('materi.edit', $materi->materi_id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('materi.destroy', $materi->materi_id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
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