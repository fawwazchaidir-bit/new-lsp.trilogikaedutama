@extends('layouts.admin.main')
@section('content')
    <div class="page-heading">
        <h3>Formulir APL-02</h3>
        <p class="text-muted">Pilih skema yang ingin Anda isi.</p>
    </div>
    <div class="page-content">
        <div class="card">
            <div class="list-group list-group-flush">
                @foreach ($registrasi as $item)
                    <a href="{{ route('peserta.apl02', ['schema' => $item->schema_id]) }}"
                        class="list-group-item list-group-item-action">
                        <strong>{{ $item->schema?->judul ?? 'Skema tidak ditemukan' }}</strong>
                        <span class="text-muted d-block">{{ $item->schema?->nomor }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
