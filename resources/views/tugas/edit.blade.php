@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Daftar</h1>

    <form action="{{ route('daftar.update', $daftar->id) }}" method="POST">
        @csrf @method('PUT')
        <input type="text" name="nama" class="form-control" value="{{ $daftar->nama }}" required>
        <button class="btn btn-warning mt-2">Update</button>
    </form>
</div>
@endsection
