@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header Card Utama -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-white"><i class="bi bi-card-checklist me-2"></i> FR.IA.01. Ceklis Observasi Praktik</h4>
            </div>
            <div class="card-body mt-2">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 25%" class="bg-light">Nama Asesi</th>
                            <td class="fw-bold">{{ $asesmen->user->name ?? 'Nama Peserta' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Skema Sertifikasi</th>
                            <td class="fw-bold">{{ $asesmen->schema->judul ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if (! $masihDiterima)
            <div class="alert alert-warning">
                Pendaftaran peserta ini tidak lagi berstatus diterima. FR.IA tidak dapat disimpan; halaman ini hanya untuk dilihat.
            </div>
        @endif

        <form action="{{ route('admin.fr-ia-01.store', $asesmen->id) }}" method="POST">
            @csrf

            <!-- Form Meta Data TUK & Tanggal -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="fw-bold"><i class="bi bi-building me-1"></i> TUK (Tempat Uji Kompetensi)</label>
                            <input type="text" name="tuk_name" class="form-control" placeholder="Masukkan nama TUK" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold"><i class="bi bi-calendar-event me-1"></i> Tanggal Asesmen</label>
                            <input type="date" name="tanggal_asesmen" class="form-control" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List KUK per Unit Kompetensi -->
            @foreach($units as $index => $unit)
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title text-white fw-bold m-0">Unit Kompetensi {{ $index + 1 }}:
                            {{ $unit->kode }} - {{ $unit->judul }}</h5>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead class="text-center align-middle bg-light">
                                <tr>
                                    <th style="width: 50%;" rowspan="2">Kriteria Unjuk Kerja (KUK)</th>
                                    <th style="width: 10%;" colspan="2">Penilaian</th>
                                    <th style="width: 40%;" rowspan="2">Penilaian Lanjut<br><small class="text-muted fw-normal">(Catatan Observasi Asesor)</small></th>
                                </tr>
                                <tr>
                                    <th style="width: 5%">K</th>
                                    <th style="width: 5%">BK</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unit->elemenKompetensis as $elemen_index => $elemenKomp)
                                    <tr class="table-info fw-bold">
                                        <td colspan="4">Elemen {{ $elemen_index + 1 }}: {{ $elemenKomp->judul }}</td>
                                    </tr>
                                    @foreach($elemenKomp->kriteriaUnjukKerjas as $kuk_index => $kuk)
                                        <tr>
                                            <td class="ps-4">
                                                <strong>Kriteria Unjuk Kerja:</strong> <br>
                                                <span class="">{{ $elemen_index + 1 }}.{{ $kuk_index + 1 }} {{ $kuk->pernyataan }}</span>
                                            </td>
                                            <td class="text-center align-middle">
                                                <input class="form-check-input border-success"
                                                    style="width: 1.5em; height: 1.5em; cursor: pointer;" type="radio"
                                                    name="kuk[{{ $kuk->id }}]" value="1" required>
                                            </td>
                                            <td class="text-center align-middle">
                                                <input class="form-check-input border-danger"
                                                    style="width: 1.5em; height: 1.5em; cursor: pointer;" type="radio"
                                                    name="kuk[{{ $kuk->id }}]" value="0" required>
                                            </td>
                                            <td class="align-middle px-3">
                                                <textarea name="penilaian_lanjut[{{ $kuk->id }}]" class="form-control" rows="2" placeholder="Tulis catatan jika diperlukan..."></textarea>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            <!-- Finalisasi Rekomendasi & Catatan -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title text-white fw-bold m-0"><i class="bi bi-pencil-square me-2"></i> Rekomendasi & Catatan Asesor</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="fw-bold">Catatan Pelaksanaan Asesmen</label>
                        <textarea name="catatan_asesor" class="form-control" rows="4" placeholder="Berikan catatan terkait pelaksanaan observasi secara keseluruhan..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold">Rekomendasi Akhir Asesor</label>
                        <select name="is_kompeten" class="form-select form-select-lg border-primary" required>
                            <option value="" disabled selected>-- Pilih Rekomendasi Akhir --</option>
                            <option value="1">Kompeten (K)</option>
                            <option value="0">Belum Kompeten (BK)</option>
                        </select>
                    </div>

                    <hr>
                    
                    <div class="text-end">
                        <a href="{{ route('admin.apl02.show', $asesmen->id) }}" class="btn btn-secondary px-4 me-2"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold" @disabled(! $masihDiterima)>
                            <i class="bi bi-save me-1"></i> Simpan Laporan Asesmen
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
