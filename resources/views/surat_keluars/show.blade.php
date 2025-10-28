@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Surat Keluar</h3>
    <a href="{{ route('surat-keluars.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card">
        <div class="card-body">
            <h5>Pengirim: {{ $suratKeluar->pengirim }}</h5>
            <p>File: <a href="{{ asset('storage/'.$suratKeluar->file) }}" target="_blank">Lihat File</a></p>
            <p>Dibuat oleh: {{ $suratKeluar->user->name ?? '-' }}</p>
            <p>Tanggal: {{ $suratKeluar->created_at->format('d-m-Y H:i') }}</p>
        </div>
    </div>
</div>
@endsection
