@extends('layouts.admin.main')
@section('content')

<style>
    .apl-header {
        margin-bottom: 3rem;
    }
    
    .apl-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        height: 100%;
    }
    
    .apl-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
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
</style>

<div class="apl-header">
    <h2 class="mb-1"><i class="bi bi-clipboard-check me-2"></i>APL (Aplikasi Peserta Lintas)</h2>
    <p class="text-muted mb-0">Kelola semua data dan dokumen aplikasi Anda dengan mudah</p>
</div>

<div class="row g-4">
    <!-- Form Aplikasi -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card apl-card">
            <a href="{{ route('form.app') }}">
                <div class="card-body text-center py-5">
                    <div class="card-icon text-primary">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h5 class="card-title">Form Aplikasi</h5>
                    <p class="card-subtitle">Isi data pribadi dan informasi aplikasi Anda</p>
                    <small class="text-primary mt-3 d-inline-block">
                        <i class="bi bi-arrow-right"></i> Lanjutkan
                    </small>
                </div>
            </a>
        </div>
    </div>

    <!-- Bukti Persyaratan -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card apl-card">
            <a href="{{ route('bukti.persyaratan') }}">
                <div class="card-body text-center py-5">
                    <div class="card-icon text-success">
                        <i class="bi bi-file-check"></i>
                    </div>
                    <h5 class="card-title">Bukti Persyaratan</h5>
                    <p class="card-subtitle">Upload dokumen persyaratan yang diperlukan</p>
                    <small class="text-success mt-3 d-inline-block">
                        <i class="bi bi-arrow-right"></i> Lanjutkan
                    </small>
                </div>
            </a>
        </div>
    </div>

    <!-- Pendaftaran Sertifikasi -->
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card apl-card">
            <a href="{{ route('all.sertifikasi') }}">
                <div class="card-body text-center py-5">
                    <div class="card-icon text-warning">
                        <i class="bi bi-certificate"></i>
                    </div>
                    <h5 class="card-title">Pendaftaran Sertifikasi</h5>
                    <p class="card-subtitle">Daftar untuk program sertifikasi yang tersedia</p>
                    <small class="text-warning mt-3 d-inline-block">
                        <i class="bi bi-arrow-right"></i> Lanjutkan
                    </small>
                </div>
            </a>
        </div>
    </div>
</div>

@endSection