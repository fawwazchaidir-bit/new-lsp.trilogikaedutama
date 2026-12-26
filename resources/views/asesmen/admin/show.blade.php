@extends('layouts.admin.main')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h6 class="mb-1">Terjadi kesalahan validasi:</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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

    @php
        $pesertaNama = $asesmen->user->userData->nama ?? $asesmen->user->name ?? '-';
        $judulSkema = $asesmen->schema->judul ?? $asesmen->schema->nama_skema ?? '-';
        $kodeSkema = $asesmen->schema->nomor ?? $asesmen->schema->kode_skema ?? null;
        $isSubmitted = $asesmen->sudahDisetujuiAsesi();
        $bisaReview = $isSubmitted && $masihDiterima && ! $asesmenSendiri;
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-0">Review APL-02</h4>
            <small class="text-muted">Evaluasi detail jawaban asesmen mandiri peserta</small>
        </div>
        <div>
            {{-- FR.IA: mati untuk asesmen milik sendiri; hanya lihat bila pendaftaran tidak lagi diterima. --}}
            @if ($asesmenSendiri)
                <button type="button" class="btn btn-primary me-2" disabled
                    title="Anda tidak dapat mengisi FR.IA.01 untuk APL-02 milik Anda sendiri">
                    <i class="bi bi-file-earmark-check"></i> Isi FR.IA.01
                </button>
                <button type="button" class="btn btn-info text-white me-2" disabled
                    title="Anda tidak dapat mengisi FR.IA.03 untuk APL-02 milik Anda sendiri">
                    <i class="bi bi-patch-question"></i> Isi FR.IA.03
                </button>
            @else
                <a href="{{ route('admin.fr-ia-01.create', $asesmen->id) }}" class="btn btn-primary me-2">
                    <i class="bi bi-file-earmark-check"></i> {{ $masihDiterima ? 'Isi' : 'Lihat' }} FR.IA.01{{ $masihDiterima ? '' : ' (hanya lihat)' }}
                </a>
                <a href="{{ route('admin.fr-ia-03.create', $asesmen->id) }}" class="btn btn-info text-white me-2">
                    <i class="bi bi-patch-question"></i> {{ $masihDiterima ? 'Isi' : 'Lihat' }} FR.IA.03{{ $masihDiterima ? '' : ' (hanya lihat)' }}
                </a>
            @endif
            @if (! $asesmen->tgl_asesor_setuju)
                @if ($masihDiterima)
                    <a href="{{ route('asesmen.apl02', $asesmen->id) }}" class="btn btn-outline-primary me-2">
                        <i class="bi bi-pencil-square"></i> Isi APL-02
                    </a>
                @else
                    <button type="button" class="btn btn-outline-secondary me-2" disabled
                        title="Pendaftaran peserta tidak lagi berstatus diterima">
                        <i class="bi bi-pencil-square"></i> Isi APL-02
                    </button>
                @endif
            @endif
            <a href="{{ route('admin.apl02.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    {{-- Di atas halaman, dekat tombol FR.IA yang mati (K4). --}}
    @if ($asesmenSendiri)
        <div class="alert alert-warning mb-3">
            Ini APL-02 milik Anda sendiri. Anda tidak dapat me-review APL-02 milik Anda sendiri dan tidak dapat
            mengisi FR.IA.01 atau FR.IA.03 untuk asesmen ini. Jawaban dan PDF tetap bisa dilihat.
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Peserta</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">Nama</small>
                            <strong>{{ $pesertaNama }}</strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $asesmen->user->email ?? '-' }}</strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">NIK</small>
                            <strong>{{ $asesmen->user->userData->nik ?? '-' }}</strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">Skema</small>
                            <strong>{{ $judulSkema }}</strong>
                            @if($kodeSkema)
                                <div><small class="text-muted">{{ $kodeSkema }}</small></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Ringkasan KUK</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total KUK</span>
                        <strong>{{ $summary['total_kuk'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Terisi</span>
                        <span class="badge bg-light-primary">{{ $summary['terisi'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Kompeten (K)</span>
                        <span class="badge bg-light-success">{{ $summary['kompeten'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Belum Kompeten (BK)</span>
                        <span class="badge bg-light-danger">{{ $summary['belum_kompeten'] }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Belum Diisi</span>
                        <span class="badge bg-light-secondary">{{ $summary['belum_diisi'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Status Pengajuan</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Submit Asesi</small>
                    @if($asesmen->tgl_asesi_setuju)
                        <span class="badge bg-success">Sudah Submit</span>
                        <div><small>{{ $asesmen->tgl_asesi_setuju->format('d M Y H:i') }}</small></div>
                    @elseif($asesmen->kertas_tanggal)
                        <span class="badge bg-info">Persetujuan di kertas</span>
                        <div><small>{{ $asesmen->kertas_tanggal->format('d M Y') }}</small></div>
                        <div><small class="text-muted">Dinyatakan oleh
                            {{ $asesmen->pencatatKertas?->userData?->nama ?: ($asesmen->pencatatKertas?->name ?? '-') }}
                            pada {{ $asesmen->kertas_dicatat_at?->format('d M Y H:i') ?? '-' }}</small></div>
                    @else
                        <span class="badge bg-warning">Belum Submit</span>
                    @endif
                </div>
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Hasil Review Saat Ini</small>
                    @if($asesmen->hasil_asesmen === 'kompeten')
                        <span class="badge bg-success">Kompeten (Lulus)</span>
                    @elseif($asesmen->hasil_asesmen === 'belum_kompeten')
                        <span class="badge bg-danger">Belum Kompeten</span>
                    @else
                        <span class="badge bg-secondary">Belum Direview</span>
                    @endif
                </div>
                <div class="col-md-4 mb-2">
                    <small class="text-muted d-block">Reviewer</small>
                    @if($asesmen->asesor)
                        <strong>{{ $asesmen->asesor->name }}</strong>
                        <div><small>{{ optional($asesmen->tgl_asesor_setuju)->format('d M Y H:i') }}</small></div>
                    @else
                        <span class="text-muted">Belum ada reviewer</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Detail Jawaban APL-02</h5>
        </div>
        <div class="card-body">
            @foreach($asesmen->schema->unitKompetensis as $unitIndex => $unit)
                @php
                    $unitCode = $unit->kode ?? $unit->kode_unit ?? '-';
                    $unitTitle = $unit->judul ?? $unit->judul_unit ?? '-';
                @endphp
                <div class="mb-4">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <td width="25%"><strong>Unit {{ $unitIndex + 1 }}</strong></td>
                                <td width="15%">Kode</td>
                                <td width="2%">:</td>
                                <td>{{ $unitCode }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td>Judul</td>
                                <td>:</td>
                                <td>{{ $unitTitle }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Pernyataan KUK</th>
                                <th width="35%">Bukti Pendukung</th>
                                <th width="15%" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($unit->elemenKompetensis as $elemenIndex => $elemen)
                                @php
                                    $elemenTitle = $elemen->judul ?? $elemen->nama_elemen ?? '-';
                                @endphp
                                <tr>
                                    <td colspan="3" class="bg-light fw-bold">
                                        {{ $elemenIndex + 1 }}. Elemen: {{ $elemenTitle }}
                                    </td>
                                </tr>

                                @foreach($elemen->kriteriaUnjukKerjas as $kukIndex => $kuk)
                                    @php 
                                        $status = $statusByKukId[$kuk->id] ?? null; 
                                        $bukti = $buktiByKukId[$kuk->id] ?? '-';
                                    @endphp
                                    <tr>
                                        <td>{{ $elemenIndex + 1 }}.{{ $kukIndex + 1 }} {{ $kuk->pernyataan }}</td>
                                        <td class="text-muted"><small>{{ $bukti ?: '-' }}</small></td>
                                        <td class="text-center">
                                            @if($status === 'K')
                                                <span class="badge bg-success">K</span>
                                            @elseif($status === 'BK')
                                                <span class="badge bg-danger">BK</span>
                                            @else
                                                <span class="badge bg-secondary">Belum Diisi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Keputusan Asesor/Admin</h5>
        </div>
        <div class="card-body">
            @if (! $masihDiterima)
                <div class="alert alert-danger mb-3">
                    Pendaftaran peserta ini tidak lagi berstatus diterima. Review tidak dapat disimpan dan APL-02 tidak
                    dapat diisi atau diubah. Jawaban dan PDF tetap bisa dilihat.
                </div>
            @elseif(!$isSubmitted)
                <div class="alert alert-warning mb-3">
                    Asesi belum men-submit APL-02. Anda belum dapat menyimpan keputusan final.
                </div>
            @endif

            {{-- Dimatikan saat dikirim: klik ganda membawa sidik lama dan akan tampak gagal padahal review sudah tersimpan. --}}
            <form method="POST" action="{{ route('admin.apl02.review', $asesmen) }}" id="form-review"
                onsubmit="const t = this.querySelector('button[type=submit]'); setTimeout(() => t.disabled = true, 0)">
                @csrf
                @method('PATCH')
                <input type="hidden" name="sidik" value="{{ $sidikReview }}">

                <div class="mb-3">
                    <label class="form-label d-block">Hasil Asesmen</label>

                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="hasil_asesmen"
                            id="hasil_kompeten"
                            value="kompeten"
                            {{ old('hasil_asesmen', $asesmen->hasil_asesmen) === 'kompeten' ? 'checked' : '' }}
                            {{ !$bisaReview ? 'disabled' : '' }}
                        >
                        <label class="form-check-label" for="hasil_kompeten">Kompeten (Lulus)</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="hasil_asesmen"
                            id="hasil_belum_kompeten"
                            value="belum_kompeten"
                            {{ old('hasil_asesmen', $asesmen->hasil_asesmen) === 'belum_kompeten' ? 'checked' : '' }}
                            {{ !$bisaReview ? 'disabled' : '' }}
                        >
                        <label class="form-check-label" for="hasil_belum_kompeten">Belum Kompeten</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="catatan_asesor" class="form-label">Catatan Asesor</label>
                    <textarea
                        id="catatan_asesor"
                        name="catatan_asesor"
                        class="form-control"
                        rows="4"
                        placeholder="Tambahkan catatan evaluasi (opsional)"
                        {{ !$bisaReview ? 'disabled' : '' }}
                    >{{ old('catatan_asesor', $asesmen->catatan_asesor) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" {{ !$bisaReview ? 'disabled' : '' }}>
                    Simpan Keputusan
                </button>
            </form>
        </div>
    </div>
@endsection
