@extends('layouts.app')

@section('content')

<div class="container py-4">
    <h3 class="mb-4">👤 Profil Saya</h3>

    <div class="card shadow">
        <div class="card-body">

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <label>Nama</label>
                <input type="text" name="name" class="form-control mb-3" value="{{ auth()->user()->name }}">

                <label>Email</label>
                <input type="email" name="email" class="form-control mb-3" value="{{ auth()->user()->email }}">

                <button class="btn btn-primary">Simpan Perubahan</button>
            </form>

        </div>
    </div>
</div>

@endsection
