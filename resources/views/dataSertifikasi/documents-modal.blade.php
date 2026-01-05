@extends('layouts.admin.main')
@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">
                <i class="bi bi-file-earmark-check me-2"></i> Validasi Dokumen Persyaratan
            </h5>
        </div>
        <div class="card-content">
            <h6 class="mb-3">Peserta: {{ $user_name }}</h6>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 35%;">Bukti Persyaratan</th>
                            <th style="width: 20%;" class="text-center">Ada</th>
                            <th style="width: 25%;" class="text-center">Memenuhi Syarat</th>
                            <th style="width: 20%;" class="text-center">Tidak Memenuhi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $doc)
                            <tr>
                                <td>
                                    <strong>{{ $doc['label'] }}</strong>
                                    @if ($doc['exists'] && $doc['id'])
                                        <br><small><a href="{{ route('download.document', $doc['id']) }}" target="_blank" class="text-primary"><i class="bi bi-download"></i> View Document</a></small>
                                    @else
                                        <br><small class="text-muted"><i class="bi bi-download"></i> View Document (Belum diupload)</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($doc['exists'])
                                        <i class="bi bi-check-circle text-success"></i>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($doc['id'])
                                        <form action="{{ route('update.document.status') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="document_id" value="{{ $doc['id'] }}">
                                            <input type="hidden" name="status" value="memenuhi_syarat">
                                            <button type="submit" class="btn btn-sm {{ $doc['status'] === 'memenuhi_syarat' ? 'btn-success' : 'btn-outline-success' }}">
                                                <i class="bi bi-check"></i>
                                            </button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($doc['id'])
                                        <form action="{{ route('update.document.status') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="document_id" value="{{ $doc['id'] }}">
                                            <input type="hidden" name="status" value="tidak_memenuhi_syarat">
                                            <button type="submit" class="btn btn-sm {{ $doc['status'] === 'tidak_memenuhi_syarat' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('data-sertifikasi.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
@endsection
