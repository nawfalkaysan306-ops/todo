@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Semua Tugas</h1>
    <a href="{{ route('daftar.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <ul>
        @forelse($semuaTugas as $tugas)
            <li>
                {{ $tugas->nama }} — <strong>{{ $tugas->selesai ? 'Selesai' : 'Belum selesai' }}</strong>
                <small>(Daftar: {{ $tugas->daftar->nama }})</small>
            </li>
        @empty
            <p>Tidak ada tugas.</p>
        @endforelse
    </ul>
</div>
@endsection
