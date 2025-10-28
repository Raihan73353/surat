@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Buat Surat Keluar</h3>
    <a href="{{ route('surat-keluars.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('surat-keluars.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Pengirim</label>
            <input type="text" name="pengirim" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>File Surat</label>
            <input type="file" name="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
