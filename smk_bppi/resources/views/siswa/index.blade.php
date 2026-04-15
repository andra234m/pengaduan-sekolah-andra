<h1>Halaman Dashboard</h1>
<h2>Data Siswa</h2>

<a href="{{ route('siswa.create') }}">Tambah Siswa</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Aksi</th>
    </tr>

    @foreach ($siswa as $s)
        <tr>
            <td>{{ $s->nama }}</td>
            <td>{{ $s->kelas }}</td>
            <td>
                <a href="{{ route('siswa.edit', $s->id) }}">Edit</a>
                |
                <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
