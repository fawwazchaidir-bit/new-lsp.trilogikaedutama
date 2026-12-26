@extends('layouts.admin.main')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header Card Utama -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-white"><i class="bi bi-patch-question me-2"></i> FR.IA.03. Daftar Pertanyaan Mendukung Observasi</h4>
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

        <form action="{{ route('admin.fr-ia-03.store', $asesmen->id) }}" method="POST">
            @csrf

            <!-- List Pertanyaan per Unit -->
            @foreach($units as $index => $unit)
                <div class="card mb-4 shadow-sm border-info">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title text-white fw-bold m-0">Unit Kompetensi {{ $index + 1 }}:
                            {{ $unit->kode }} - {{ $unit->judul }}</h5>
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="text-center align-middle bg-light">
                                <tr>
                                    <th style="width: 80%;" rowspan="2">Pertanyaan</th>
                                    <th style="width: 20%;" colspan="2">Pencapaian</th>
                                </tr>
                                <tr>
                                    <th style="width: 10%">Ya</th>
                                    <th style="width: 10%">Tdk</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($unit->frIa03Pertanyaans as $pertanyaan)
                                    <!-- Baris Pertanyaan -->
                                    <tr>
                                        <td class="fw-bold">
                                            {{ $loop->iteration }}. {{ $pertanyaan->pertanyaan }}
                                        </td>
                                        @php
                                            $isCheckedYa = false;
                                            $isCheckedTdk = false;
                                            $tanggapanValue = '';
                                            if (isset($jawabans) && isset($jawabans[$pertanyaan->id])) {
                                                $tanggapanValue = $jawabans[$pertanyaan->id]['tanggapan'];
                                                if ($jawabans[$pertanyaan->id]['pencapaian'] === 1) $isCheckedYa = true;
                                                if ($jawabans[$pertanyaan->id]['pencapaian'] === 0) $isCheckedTdk = true;
                                            }
                                        @endphp
                                        <td class="text-center align-middle">
                                            <input class="form-check-input border-success" 
                                                   style="width: 1.5em; height: 1.5em; cursor: pointer;" 
                                                   type="radio" 
                                                   name="pencapaian[{{ $pertanyaan->id }}]" value="1" 
                                                   {{ $isCheckedYa ? 'checked' : '' }} required>
                                        </td>
                                        <td class="text-center align-middle">
                                            <input class="form-check-input border-danger" 
                                                   style="width: 1.5em; height: 1.5em; cursor: pointer;" 
                                                   type="radio" 
                                                   name="pencapaian[{{ $pertanyaan->id }}]" value="0"
                                                   {{ $isCheckedTdk ? 'checked' : '' }} required>
                                        </td>
                                    </tr>
                                    <!-- Baris Tanggapan -->
                                    <tr class="table-light">
                                        <td colspan="3" class="px-4">
                                            <label class="fw-bold text-muted small mb-1">Tanggapan Asesi:</label>
                                            <textarea name="tanggapan[{{ $pertanyaan->id }}]" class="form-control" rows="2" placeholder="Ketik tanggapan / respon lisan dari Asesi di sini..." required>{{ $tanggapanValue }}</textarea>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
                                            <em>Belum ada Master Pertanyaan (FR.IA.03) untuk Unit Kompetensi ini.</em><br>
                                            <small>Silakan tambahkan data master pertanyaan terlebih dahulu.</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            <!-- Finalisasi Rekomendasi & Catatan -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title text-white fw-bold m-0"><i class="bi bi-pencil-square me-2"></i> Umpan Balik & Kesimpulan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="fw-bold">Umpan Balik untuk Asesi</label>
                        <textarea name="umpan_balik" class="form-control" rows="4" placeholder="Berikan umpan balik atas wawancara/jawaban asesi..." required>{{ $frIa03->umpan_balik ?? '' }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold">Rekomendasi / Keputusan</label>
                        @php
                            $isKomp = isset($frIa03->is_kompeten) && $frIa03->is_kompeten == 1;
                            $isBK = isset($frIa03->is_kompeten) && $frIa03->is_kompeten === 0;
                        @endphp
                        <select name="is_kompeten" class="form-select form-select-lg border-primary" required>
                            <option value="" disabled {{ !isset($frIa03) ? 'selected' : '' }}>-- Pilih Rekomendasi Akhir --</option>
                            <option value="1" {{ $isKomp ? 'selected' : '' }}>Memuaskan (Direkomendasikan)</option>
                            <option value="0" {{ $isBK ? 'selected' : '' }}>Belum Memuaskan (Tidak Direkomendasikan)</option>
                        </select>
                    </div>

                    <hr>
                    
                    <div class="text-end">
                        <a href="{{ route('admin.apl02.show', $asesmen->id) }}" class="btn btn-secondary px-4 me-2"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-primary px-4 fw-bold" @disabled(! $masihDiterima)>
                            <i class="bi bi-save me-1"></i> Simpan Laporan FR.IA.03
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
