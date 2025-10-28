@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Surat</h3>
    <a href="{{ route('surats.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mt-2 mb-0">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('surats.update', $surat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nomor_surat" class="form-label">Nomor Surat</label>
            <input type="text" name="nomor_surat" id="nomor_surat" class="form-control"
                   value="{{ old('nomor_surat', $surat->nomor_surat) }}" readonly>
            <small class="text-muted">Nomor surat tidak bisa diubah.</small>
        </div>

        <div class="mb-3">
            <label for="perihal" class="form-label">Perihal</label>
            <input type="text" name="perihal" id="perihal" class="form-control"
                   value="{{ old('perihal', $surat->perihal) }}" required>
        </div>

        <div class="mb-3">
            <label for="tujuan" class="form-label">Tujuan Surat</label>
            <input type="text" name="tujuan" id="tujuan" class="form-control"
                   value="{{ old('tujuan', $surat->tujuan) }}" required>
        </div>

        <div class="mb-3">
            <label for="isi_surat" class="form-label">Isi Surat</label>
            <textarea name="isi_surat" id="isi_surat" rows="8" class="form-control" required>{{ old('isi_surat', $surat->isi_surat) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
    </form>
</div>
@endsection
