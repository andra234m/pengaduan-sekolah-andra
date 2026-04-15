@extends('dashboard.index')

@section('content')
<h2>Daftar Guru</h2>
<a href="{{ route('guru.create') }}" class="btn btn-primary mb-3">Tambah Guru</a>
<table class="table table-striped">
    <thead>
        <tr>
            <th>NIK</th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>STS Pegawai</th>
            <th>Jenis GTK</th>
            <th>Jabatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($gurus as $guru)
        <tr>
            <td>{{ $guru->nik }}</td>
            <td>{{ $guru->nama }}</td>
            <td>{{ $guru->jk }}</td>
            <td>{{ $guru->tempat_lahir }}</td>
            <td>{{ $guru->tanggal_lahir }}</td>
            <td>{{ $guru->sts_pegawai }}</td>
            <td>{{ $guru->jenis_gtk }}</td>
            <td>{{ $guru->jabatan }}</td>
            <td>
                <a href="{{ route('guru.edit', $guru) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('guru.destroy', $guru) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</button>
                </form>
                <a href="{{ route('guru.show', $guru) }}" class="btn btn-info btn-sm">Lihat</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
