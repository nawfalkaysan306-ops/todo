@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Tugas</h1>
    <a href="{{ route('daftar.create') }}" class="btn btn-primary mb-3">Tambah Daftar Baru</a>
    <a href="{{ route('tugas.semua') }}" class="btn btn-secondary mb-3">Lihat Semua Tugas</a>

    @foreach($daftarTugas as $daftar)
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <strong>{{ $daftar->nama }}</strong>
                <div>
                    <a href="{{ route('daftar.edit', $daftar->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('daftar.destroy', $daftar->id) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <ul>
                    @forelse($daftar->tugas as $tugas)
                        <li>
                            @if($tugas->selesai)
                                <s>{{ $tugas->nama }}</s>
                            @else
                                {{ $tugas->nama }}
                            @endif

                            <span class="float-end">
                                @if(!$tugas->selesai)
                                <form action="{{ route('tugas.selesai', $tugas->id) }}" method="POST" style="display:inline-block">
                                    @csrf @method('PUT')
                                    <button class="btn btn-sm btn-success">Selesai</button>
                                </form>
                                @endif

                                <form action="{{ route('tugas.destroy', $tugas->id) }}" method="POST" style="display:inline-block">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </span>
                        </li>
                    @empty
                        <p>Belum ada tugas.</p>
                    @endforelse
                </ul>

                <form action="{{ route('tugas.store', $daftar->id) }}" method="POST" class="mt-3">
                    @csrf
                    <input type="text" name="nama" class="form-control" placeholder="Tugas baru...">
                    <button class="btn btn-primary mt-2">Tambah Tugas</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
