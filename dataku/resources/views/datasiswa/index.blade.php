<form action="{{ route('datasiswa.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" required>
    <button type="submit">Import Excel</button>
</form>

<a href="{{ route('datasiswa.export') }}" class="btn btn-success">Export Excel</a>
