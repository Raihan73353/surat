@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Surat Keluar</h3>
    <a href="{{ route('surat-keluars.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <form action="{{ route('surat-keluars.update', $surat_keluar->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Pengirim</label>
            <input type="text" name="pengirim" value="{{ $surat_keluar->pengirim }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>File Surat (biarkan kosong jika tidak ingin diubah)</label>
            <input type="file" name="file" class="form-control">
            <p class="mt-2">File saat ini:
                <a href="{{ asset('storage/'.$surat_keluar->file) }}" target="_blank">Lihat File</a>
            </p>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</div>
@endsection
