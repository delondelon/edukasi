@extends('layouts.app')

@section('content')
<div class="container">
    <br>
    <h4>Daftar Santri</h4>
    <a href="{{ route('santri.create') }}" class="btn btn-primary mb-3">Tambah Santri</a>

    <table class="table table-bordered table-sm" id="tabel-santri">
        <thead class="table-light">
            <tr>
                <th style="text-align: center">ID</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Prodi Pesantren</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($santris as $santri)
            <tr>
                <td class="text-center">{{ $santri->santri_id }}</td>
                <td>{{ $santri->nama }}</td>
                <td>{{ $santri->tanggal_lahir }}</td>
                <td>{{ $santri->jenis_kelamin }}</td>
                <td>{{ $santri->alamat }}</td>
                <td>{{ $santri->no_hp }}</td>
                <td>{{ $santri->prodi_pesantr }}</td>
                <td class="text-center">
                    <a href="{{ route('santri.edit', $santri->santri_id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('santri.destroy', $santri->santri_id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Yakin ingin menghapus data santri ini?')">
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

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function () {
        $('#tabel-santri').DataTable({
            columnDefs: [
                { orderable: false, targets: 7 } // Non-sortable for Aksi column
            ]
        });
    });
</script>
@endpush