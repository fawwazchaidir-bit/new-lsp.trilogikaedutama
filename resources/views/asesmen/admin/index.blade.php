@extends('layouts.admin.main')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($belumPunyaApl02->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Peserta diterima yang belum punya APL-02</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Skema</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($belumPunyaApl02 as $pendaftaran)
                            <tr>
                                <td>{{ $pendaftaran->user->userData?->nama ?: $pendaftaran->user->name }}</td>
                                <td>{{ $pendaftaran->schema->judul }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.apl02.isi', $pendaftaran->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Isi APL-02</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title mb-3">Review APL-02</h4>

            <form method="GET" action="{{ route('admin.apl02.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input
                        type="text"
                        class="form-control"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama, email, atau NIK"
                    >
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="submission">
                        <option value="">Semua Status Submit</option>
                        <option value="submitted" {{ $submission === 'submitted' ? 'selected' : '' }}>Sudah Submit APL-02</option>
                        <option value="pending" {{ $submission === 'pending' ? 'selected' : '' }}>Belum Submit APL-02</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="hasil">
                        <option value="">Semua Hasil Asesmen</option>
                        <option value="kompeten" {{ $hasil === 'kompeten' ? 'selected' : '' }}>Kompeten</option>
                        <option value="belum_kompeten" {{ $hasil === 'belum_kompeten' ? 'selected' : '' }}>Belum Kompeten</option>
                        <option value="pending" {{ $hasil === 'pending' ? 'selected' : '' }}>Belum Direview</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Peserta</th>
                            <th>Skema</th>
                            <th>Progress KUK</th>
                            <th>Status Submit</th>
                            <th>Hasil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($asesmens as $asesmen)
                            @php
                                $pesertaNama = $asesmen->user->userData->nama ?? $asesmen->user->name ?? '-';
                                $judulSkema = $asesmen->schema->judul ?? $asesmen->schema->nama_skema ?? '-';
                                $kodeSkema = $asesmen->schema->nomor ?? $asesmen->schema->kode_skema ?? null;
                            @endphp
                            <tr>
                                <td>{{ $asesmens->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="fw-bold">{{ $pesertaNama }}</div>
                                    <small class="text-muted">{{ $asesmen->user->email ?? '-' }}</small>
                                </td>
                                <td>
                                    <div>{{ $judulSkema }}</div>
                                    @if($kodeSkema)
                                        <small class="text-muted">{{ $kodeSkema }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light-primary">Diisi: {{ $asesmen->total_diisi }}</span>
                                    <span class="badge bg-light-success">K: {{ $asesmen->total_k }}</span>
                                    <span class="badge bg-light-danger">BK: {{ $asesmen->total_bk }}</span>
                                </td>
                                <td>
                                    @if($asesmen->tgl_asesi_setuju)
                                        <span class="badge bg-success">Sudah Submit</span>
                                        <div><small class="text-muted">{{ $asesmen->tgl_asesi_setuju->format('d M Y H:i') }}</small></div>
                                    @elseif($asesmen->kertas_tanggal)
                                        <span class="badge bg-info">Persetujuan di kertas</span>
                                        <div><small class="text-muted">{{ $asesmen->kertas_tanggal->format('d M Y') }}</small></div>
                                    @else
                                        <span class="badge bg-warning">Belum Submit</span>
                                    @endif
                                </td>
                                <td>
                                    @if($asesmen->hasil_asesmen === 'kompeten')
                                        <span class="badge bg-success">Kompeten</span>
                                    @elseif($asesmen->hasil_asesmen === 'belum_kompeten')
                                        <span class="badge bg-danger">Belum Kompeten</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Direview</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.apl02.show', $asesmen) }}" class="btn btn-sm btn-primary">
                                        Review
                                    </a>
                                    <div class="btn-group ms-1">
                                        {{-- strategy fixed: menu tidak terpotong oleh .table-responsive --}}
                                        <button type="button" class="btn btn-sm btn-info dropdown-toggle"
                                            data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'
                                            aria-expanded="false" title="Unduh PDF APL-02">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" target="_blank"
                                                    href="{{ route('admin.apl02.pdf', $asesmen) }}">Dengan blok admin</a></li>
                                            <li><a class="dropdown-item" target="_blank"
                                                    href="{{ route('admin.apl02.pdf', [$asesmen, 'blok_admin' => 0]) }}">Tanpa blok admin</a></li>
                                        </ul>
                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data APL-02.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $asesmens->links() }}
            </div>
        </div>
    </div>
@endsection
