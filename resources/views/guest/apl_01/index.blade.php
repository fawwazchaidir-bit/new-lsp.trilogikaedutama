@extends('layouts.admin.main')
@section('content')

    <style>
        .apl-header {
            margin-bottom: 2rem;
        }

        .progress-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .progress-card h3 {
            margin-bottom: 1rem;
        }

        .progress-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .progress-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .progress-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .progress-icon.selesai {
            /* background-color: rgba(255,255,255,0.3); */
            color: #4caf50;
        }

        .progress-icon.proses {
            /* background-color: rgba(255,193,7,0.3); */
            color: #fff59d;
        }

        .progress-icon.belum {
            /* background-color: rgba(244,67,54,0.3); */
            color: #ef5350;
        }

        .progress-text {
            flex: 1;
        }

        .progress-text strong {
            display: block;
            margin-bottom: 0.25rem;
        }

        .progress-text small {
            display: block;
            opacity: 0.9;
        }

        .badge-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-selesai {
            background-color: #4caf50;
            color: white;
        }

        .badge-proses {
            background-color: #ffc107;
            color: #333;
        }

        .badge-belum {
            background-color: #f44336;
            color: white;
        }

        .step-guide {
            /* background: #f5f5f5; */
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .step-item {
            display: flex;
            margin-bottom: 1.5rem;
        }

        .step-number {
            background: #667eea;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 1.5rem;
            flex-shrink: 0;
        }

        .step-content h5 {
            margin-bottom: 0.5rem;
            color: #333;
        }

        .step-content p {
            margin: 0;
            color: #666;
            font-size: 0.95rem;
        }

        .apl-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .apl-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .apl-card a {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: #2c3e50;
        }

        .card-subtitle {
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .info-banner {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 1.5rem;
            border-radius: 5px;
            margin-bottom: 2rem;
        }

        .info-banner strong {
            color: #1565c0;
        }

        .timeline {
            position: relative;
            padding: 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 19px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #ddd;
        }

        .timeline-item {
            position: relative;
            padding-left: 60px;
            padding-bottom: 2rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: white;
            border: 3px solid #ddd;
        }

        .timeline-item.active::before {
            background: #4caf50;
            border-color: #4caf50;
        }

        .timeline-item.pending::before {
            background: #fff9c4;
            border-color: #fbc02d;
        }

        /* coba start */
        @media (max-width: 576px) {

            .progress-card {
                padding: 1.25rem;
                border-radius: 14px;
            }

            .progress-item {
                align-items: flex-start;
                gap: 12px;
            }

            .progress-icon {
                width: 34px;
                height: 34px;
                font-size: 1rem;
                margin-right: 0;
                flex-shrink: 0;
            }

            .progress-text strong {
                font-size: 0.95rem;
            }

            .progress-text small {
                font-size: 0.8rem;
                line-height: 1.4;
            }

            .badge-status {
                margin-top: 6px;
                align-self: flex-start;
                font-size: 0.75rem;
                padding: 0.35rem 0.75rem;
            }

            .progress-item {
                flex-direction: column;
                padding-left: 44px;
                position: relative;
            }

            .progress-icon {
                position: absolute;
                left: 0;
                top: 0;
            }

            /* Step guide lebih ringkas */
            .step-guide {
                padding: 1.25rem;
            }

            .step-item {
                margin-bottom: 1rem;
            }

            .step-number {
                width: 32px;
                height: 32px;
                font-size: 0.85rem;
                margin-right: 1rem;
            }

            .step-content h5 {
                font-size: 0.95rem;
            }

            .step-content p {
                font-size: 0.8rem;
                line-height: 1.4;
            }

            /* Action card lebih compact */
            .apl-card .card-body {
                padding: 1.5rem 1rem;
            }

            .card-icon {
                font-size: 2rem;
                margin-bottom: 0.75rem;
            }

            .card-title {
                font-size: 1rem;
            }

            .card-subtitle {
                font-size: 0.8rem;
            }

            /* Header */
            .apl-header h2 {
                font-size: 1.25rem;
            }

            .info-banner {
                padding: 1rem;
                font-size: 0.85rem;
            }
        }

        /* coba end */
    </style>

    <div class="apl-header">
        <h2 class="mb-1"><i class="bi bi-clipboard-check me-2"></i>APL (Aplikasi Peserta Lintas)</h2>
        <p class="text-muted mb-0">Kelola semua data dan dokumen aplikasi Anda dengan mudah</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <!-- Info Banner -->
    <div class="info-banner">
        <i class="bi bi-info-circle me-2"></i>
        <strong>Informasi:</strong> Silakan lengkapi semua tahap APL sesuai urutan di bawah ini. Anda dapat kembali dan
        mengubah data kapan saja sampai data Anda dikonfirmasi oleh admin.
    </div>

    <!-- Progress Section -->
    <div class="progress-card">
        <h3><i class="bi bi-progress-check me-2"></i>Status Pendaftaran Anda</h3>

        <div class="progress-item">
            <div class="progress-icon {{ $formAppStatus }}">
                @if($formAppStatus === 'selesai')
                    <i class="bi bi-check-circle"></i>
                @elseif($formAppStatus === 'proses')
                    <i class="bi bi-hourglass-split"></i>
                @else
                    <i class="bi bi-x-circle"></i>
                @endif
            </div>
            <div class="progress-text">
                <strong>1. Form Aplikasi</strong>
                <small>Pilih program & lengkapi data diri</small>
            </div>
            <span class="badge-status badge-{{ $formAppStatus }}">
                @if($formAppStatus === 'selesai') ✓ Selesai
                @elseif($formAppStatus === 'proses') ⏱ Proses
                @else ✗ Belum
                @endif
            </span>
        </div>

        <div class="progress-item">
            <div class="progress-icon {{ $buktiStatus }}">
                @if($buktiStatus === 'selesai')
                    <i class="bi bi-check-circle"></i>
                @elseif($buktiStatus === 'proses')
                    <i class="bi bi-hourglass-split"></i>
                @else
                    <i class="bi bi-x-circle"></i>
                @endif
            </div>
            <div class="progress-text">
                <strong>2. Bukti Persyaratan</strong>
                <small>Upload dokumen ({{ $buktiSelesai }}/{{ count($buktiPerlu) }} )</small>
            </div>
            <span class="badge-status badge-{{ $buktiStatus }}">
                @if($buktiStatus === 'selesai') ✓ Selesai
                @elseif($buktiStatus === 'proses') ⏱ Proses
                @else ✗ Belum
                @endif
            </span>
        </div>

        <div class="progress-item">
            <div class="progress-icon {{ $sertifikasiStatus }}">
                @if($sertifikasiStatus === 'diterima' || $sertifikasiStatus === 'selesai')
                    <i class="bi bi-check-circle"></i>
                @elseif($sertifikasiStatus === 'daftar' || $sertifikasiStatus === 'proses')
                    <i class="bi bi-hourglass-split"></i>
                @else
                    <i class="bi bi-x-circle"></i>
                @endif
            </div>
            <div class="progress-text">
                <strong>3. Status Pendaftaran Sertifikasi</strong>
                <small>Menunggu verifikasi admin</small>
            </div>
            <span
                class="badge-status badge-{{ $sertifikasiStatus === 'diterima' || $sertifikasiStatus === 'selesai' ? 'selesai' : ($sertifikasiStatus === 'daftar' || $sertifikasiStatus === 'proses' ? 'proses' : 'belum') }}">
                @if($sertifikasiStatus === 'diterima' || $sertifikasiStatus === 'selesai') ✓ Diterima
                @elseif($sertifikasiStatus === 'daftar' || $sertifikasiStatus === 'proses') ⏱ Menunggu Konfirmasi
                @elseif($sertifikasiStatus === 'tidak diterima') ✗ Tidak Diterima
                @else ✗ Belum
                @endif
            </span>
        </div>
    </div>

    @if ($registrasi->count() > 1)
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-3">Pendaftaran Anda</h5>
                <ul class="list-group">
                    @foreach ($registrasi as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $item->schema?->judul ?? 'Skema tidak ditemukan' }}</span>
                            <span class="badge bg-{{ $item->status === 'diterima' ? 'success' : ($item->status === 'daftar' ? 'warning text-dark' : 'secondary') }}">
                                {{ $item->status === 'daftar' ? 'Menunggu Konfirmasi' : ucwords($item->status) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Panduan Langkah-Langkah -->
    <div class="step-guide">
        <h4 class="mb-3"><i class="bi bi-book me-2"></i>Panduan Lengkap Mendaftar APL</h4>

        <div class="step-item">
            <div class="step-number">1</div>
            <div class="step-content">
                <h5>Isi Form Aplikasi</h5>
                <p>Mulai dengan mengisi data pribadi Anda lengkap, termasuk identitas, alamat, dan informasi pendidikan.
                    Data ini sangat penting untuk proses sertifikasi Anda.</p>
            </div>
        </div>

        <div class="step-item">
            <div class="step-number">2</div>
            <div class="step-content">
                <h5>Upload Bukti Persyaratan</h5>
                <p>Upload dokumen yang diperlukan seperti ijazah, surat pengalaman kerja, KTP, pas foto, dan CV. Pastikan
                    dokumen dalam format PDF/JPG/PNG dan ukuran maksimal {{ \App\Models\BuktiPersyaratan::MAKS_LABEL }}.</p>
            </div>
        </div>

        {{-- <div class="step-item">
            <div class="step-number">3</div>
            <div class="step-content">
                <h5>Daftar Skema Sertifikasi</h5>
                <p>Pilih skema sertifikasi yang ingin Anda ikuti dan tentukan tujuan sertifikasi Anda. Admin akan meninjau
                    dan mengkonfirmasi pendaftaran Anda.</p>
            </div>
        </div> --}}

        <div class="step-item">
            <div class="step-number">3</div>
            <div class="step-content">
                <h5>Tunggu Konfirmasi Admin</h5>
                <p>Setelah Anda mengirimkan semua data, admin akan meninjau dokumen Anda. Status akan berubah menjadi
                    "Diterima" atau "Tidak Diterima".</p>
            </div>
        </div>
    </div>

    <!-- Action Cards -->
    <div class="row g-4">
        <!-- Form Aplikasi -->
        <div class="col-12 col-md-6 col-lg-6">
            <div class="card apl-card">
                <a href="{{ route('form.app') }}">
                    <div class="card-body text-center py-5">
                        <div class="card-icon text-primary">
                            <i class="bi bi-pencil-square"></i>
                        </div>
                        <h5 class="card-title">Form Aplikasi</h5>
                        <p class="card-subtitle">Isi data pribadi dan informasi aplikasi Anda</p>
                        <div class="mt-3">
                            @if($formAppStatus === 'selesai')
                                <span class="badge bg-success">✓ Selesai</span>
                            @else
                                <small class="text-primary">
                                    <i class="bi bi-arrow-right"></i> Lanjutkan
                                </small>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Bukti Persyaratan -->
        <div class="col-12 col-md-6 col-lg-6">
            <div class="card apl-card">
                <a href="{{ route('bukti.persyaratan') }}">
                    <div class="card-body text-center py-5">
                        <div class="card-icon text-success">
                            <i class="bi bi-file-check"></i>
                        </div>
                        <h5 class="card-title">Bukti Persyaratan</h5>
                        <p class="card-subtitle">Upload dokumen persyaratan ({{ $buktiSelesai }}/{{ count($buktiPerlu) }})
                        </p>
                        <div class="mt-3">
                            @if($buktiStatus === 'selesai')
                                <span class="badge bg-success">✓ Selesai</span>
                            @else
                                <small class="text-success">
                                    <i class="bi bi-arrow-right"></i> Lanjutkan
                                </small>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Pendaftaran Sertifikasi -->
        {{-- <div class="col-12 col-md-6 col-lg-4">
            <div class="card apl-card" style="opacity: 0.6; pointer-events: none; cursor: not-allowed;">
                <a href="{{ route('all.sertifikasi') }}" style="pointer-events: none;">
                    <div class="card-body text-center py-5">
                        <div class="card-icon text-warning">
                            <i class="bi bi-certificate"></i>
                        </div>
                        <h5 class="card-title">Pendaftaran Sertifikasi</h5>
                        <p class="card-subtitle">Daftar untuk program sertifikasi yang tersedia</p>
                        <div class="mt-3">
                            @if($sertifikasiStatus === 'diterima' || $sertifikasiStatus === 'selesai')
                            <span class="badge bg-success">✓ Diterima</span>
                            @elseif($sertifikasiStatus === 'daftar' || $sertifikasiStatus === 'proses')
                            <span class="badge bg-warning text-dark">⏱ Menunggu</span>
                            @else
                            <span class="badge bg-secondary">Tidak Tersedia</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        </div> --}}
    </div>

    <!-- Summary Info -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-warning" role="alert">
                <h5><i class="bi bi-lightbulb me-2"></i>Tips Penting:</h5>
                <ul class="mb-0 ps-3">
                    <li>Pastikan semua data yang Anda isi <strong>lengkap dan akurat</strong></li>
                    <li>Upload dokumen yang <strong>jelas</strong> dan dalam format yang benar</li>
                    <li>Setelah admin mengkonfirmasi, Anda dapat melihat status di halaman ini</li>
                    <li>Jika ada pertanyaan, silakan hubungi admin melalui contact us</li>
                </ul>
            </div>
        </div>
    </div>


@endsection