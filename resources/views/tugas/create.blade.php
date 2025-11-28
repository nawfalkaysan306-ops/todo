@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Daftar Tugas</h1>

    <form action="{{ route('daftar.store') }}" method="POST">
        @csrf
        <input type="text" name="nama" class="form-control" placeholder="Nama daftar..." required>
        <button class="btn btn-primary mt-2">Simpan</button>
    </form>
</div>
@endsection
