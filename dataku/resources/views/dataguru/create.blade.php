@extends('dashboard.index')

@section('content')
<h2>Tambah Guru</h2>
<form action="{{ route('guru.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="jk" class="form-control" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Status Pegawai</label>
        <input type="text" name="sts_pegawai" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jenis GTK</label>
        <input type="text" name="jenis_gtk" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Jabatan</label>
        <input type="text" name="jabatan" class="form-control" required>
    </div>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
