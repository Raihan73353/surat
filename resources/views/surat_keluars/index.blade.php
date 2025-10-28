@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daftar Surat Keluar</h3>
    <a href="{{ route('surat-keluars.create') }}" class="btn btn-primary mb-3">+ Buat Surat</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Pengirim</th>
                <th>File</th>
                <th>Ditambahkan Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($surats as $s)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $s->pengirim }}</td>
                    <td><a href="{{ asset('storage/'.$s->file) }}" target="_blank">Lihat File</a></td>
                    <td>{{ $s->user->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('surat-keluars.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('surat-keluars.destroy', $s->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus surat ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
