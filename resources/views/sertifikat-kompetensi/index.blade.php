@extends('layouts.admin.main')

@section('title', 'Manajemen Sertifikat Kompetensi')

@section('content')

<style>
/* === AKSI COLUMN FIX === */
.td-aksi {
    width: 220px;
    min-width: 220px;
    white-space: nowrap;
}

.aksi-wrapper {
    display: flex;
    gap: 4px;
    flex-wrap: nowrap;
}

/* === BATASI TEKS PANJANG === */
.text-truncate-2 {
    max-width: 320px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Optional hover tooltip feel */
.text-truncate-2:hover {
    cursor: help;
}

/* disable button */
.btn-disabled {
    pointer-events: none;
    opacity: 0.5;
}
</style>

<div class="page-heading">
    {{-- <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Manajemen E-Sertifikat</h3>
                <p class="text-subtitle text-muted">Kelola sertifikat digital peserta</p>
            </div>
        </div>
    </div> --}}

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h3>Daftar Sertifikat Kompetensi</h3>
                    <hr style="border: 2px solid #94bde9;">
                    <a href="{{ route('sertifikat-kompetensi.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Buat Sertifikat
                        </a>

                {{-- <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Daftar Sertifikat</h5>
                    <div>
                        <a href="{{ route('esertif.bulk.create') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Buat Batch
                        </a>
                        <a href="{{ route('esertif.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Buat Sertifikat
                        </a>
                    </div>
                </div> --}}
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Sertifikat</th>
                                <th>Nama Peserta</th>
                                <th>Program</th>
                                <th>Schema</th>
                                <th>Tanggal Terbit</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sertifikats as $sertifikat)
                                <tr>
                                    <td>{{ $sertifikat->no_sertifikat ?? '-' }}</td>
                                    <td>{{ $sertifikat->peserta->nama ?? '-' }}</td>
                                    <td class="text-truncate-2" title="{{ $sertifikat->program->title ?? ($sertifikat->program->nama ?? '-') }}">{{ $sertifikat->program->title ?? ($sertifikat->program->nama ?? '-') }}</td>
                                    <td>{{ $sertifikat->schema->judul ?? ($sertifikat->schema->nama ?? '-') }}</td>
                                    <td>{{ $sertifikat->tanggal_terbit?->format('d/m/Y') ?? '-' }}</td>
                                    <td>
                                        @if($sertifikat->status == 'draft')
                                            <span class="badge bg-warning">Draft</span>
                                        @else
                                            <span class="badge bg-success">Published</span>
                                        @endif
                                    </td>
                                    <td class="td-aksi">
                                        <div class="aksi-wrapper">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('sertifikat-kompetensi.show', $sertifikat->id) }}"
                                               class="btn btn-sm btn-info"
                                               title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('sertifikat-kompetensi.preview', $sertifikat->id) }}"
                                               class="btn btn-sm btn-success"
                                               title="Preview"
                                               target="_blank">
                                                <i class="bi bi-file-earmark-text"></i>
                                            </a>
                                            
                                            {{-- Download PDF --}}
                                            @if($sertifikat->status === 'published')
                                                <a href="{{ route('sertifikat-kompetensi.download', $sertifikat->id) }}"
                                                class="btn btn-sm btn-primary"
                                                title="Download PDF">
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-primary btn-disabled"
                                                        title="Sertifikat masih draft, belum bisa diunduh">
                                                    <i class="bi bi-download"></i>
                                                </button>
                                            @endif

                                            {{-- Edit --}}
                                            @if($sertifikat->status === 'published')
                                                <a href="{{ route('sertifikat-kompetensi.edit', $sertifikat->id) }}"
                                                class="btn btn-sm btn-warning"
                                                title="Edit Sertifikat">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @else
                                                <button class="btn btn-sm btn-warning btn-disabled"
                                                        title="Sertifikat masih draft, tidak bisa diedit">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                            @endif
                                            <form action="{{ route('sertifikat-kompetensi.destroy', $sertifikat->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus sertifikat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                            @if($sertifikat->status == 'draft')
                                                @role('super-admin')
                                                <form action="{{ route('sertifikat-kompetensi.publish', $sertifikat->id) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Yakin ingin menerbitkan (ACC) sertifikat ini?')">
                                                    @csrf
                                                    <button type="submit"
                                                            class="btn btn-sm btn-success"
                                                            title="ACC / Publish">
                                                        <i class="bi bi-check-circle"></i> ACC
                                                    </button>
                                                </form>
                                                @else
                                                <span class="badge bg-secondary" title="Hanya Super Admin yang dapat ACC">Pending ACC</span>
                                                @endrole
                                            @endif
                                        </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                <td colspan="7" class="text-center">Belum ada data sertifikat</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $sertifikats->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
