@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daftar Surat</h3>
    <a href="{{ route('surats.create') }}" class="btn btn-primary mb-3">+ Buat Surat</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nomor Surat</th>
                <th>Perihal</th>
                <th>Tujuan</th>
                <th>Dibuat oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($surats as $s)
            <tr>
                <td>{{ $s->nomor_surat }}</td>
                <td>{{ $s->perihal }}</td>
                <td>{{ $s->tujuan }}</td>
                <td>{{ $s->user->name }}</td>
                <td>
                    <a href="{{ route('surats.show', $s->id) }}" class="btn btn-info btn-sm">Lihat</a>
                    <a href="{{ route('surats.edit', $s->id) }}" class="btn btn-warning btn-sm">edit</a>
                    <a href="{{ route('surats.pdf', $s->id) }}" class="btn btn-success btn-sm">Cetak</a>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $surats->links() }}
</div>
@endsection
