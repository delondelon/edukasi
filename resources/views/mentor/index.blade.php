@extends('layouts.app')
@section('content')
<div class="container">
    <br>
    <h4>Daftar Mentor</h4>
    <a href="{{ route('mentor.create') }}" class="btn btn-primary mb-3">Tambah Mentor</a>

    <table class="table table-bordered table-sm">
        <thead class="table-light">
            <tr>
                <th style="text-align: center">ID</th>
                <th>Nama</th>
                <th>Keahlian</th>
                <th>Kontak</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mentors as $mentor)
            <tr>
                <td class="text-center">{{ $mentor->mentor_id }}</td>
                <td>{{ $mentor->nama }}</td>
                <td>{{ $mentor->keahlian }}</td>
                <td>{{ $mentor->kontak }}</td>
                <td class="text-center">
                    <a href="{{ route('mentor.edit', $mentor->mentor_id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('mentor.destroy', $mentor->mentor_id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus data mentor ini?')">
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