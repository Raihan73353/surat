@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Surat</h3>
    <a href="{{ route('surats.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    <a href="{{ route('surats.cetak', $surat->id) }}" class="btn btn-success mb-3">🖨 Cetak Surat</a>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th width="200">Nomor Surat</th>
                    <td>: {{ $surat->nomor_surat }}</td>
                </tr>
                <tr>
                    <th>Perihal</th>
                    <td>: {{ $surat->perihal }}</td>
                </tr>
                <tr>
                    <th>Tujuan</th>
                    <td>: {{ $surat->tujuan }}</td>
                </tr>
                <tr>
                    <th>Dibuat oleh</th>
                    <td>: {{ $surat->user->name }}</td>
                </tr>
                <tr>
                    <th>Tanggal Buat</th>
                    <td>: {{ $surat->created_at->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <hr>

            <h5>Isi Surat:</h5>
            <div class="mt-2" style="white-space: pre-line;">
                {{ $surat->isi_surat }}
            </div>
        </div>
    </div>
</div>
@endsection
