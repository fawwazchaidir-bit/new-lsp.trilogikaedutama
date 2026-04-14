@extends('layouts.admin.main')

@section('content')
<div class="container-fluid" style="position: relative;">
    @php
        // Inject toastify script and standard styles if needed
        $hasBK = in_array('BK', $pilihanKuk);
        $isLocked = !empty($asesmen->tgl_asesor_setuju);
    @endphp

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-white"><i class="bi bi-file-earmark-check border-0"></i> APL-02: Asesmen Mandiri</h4>
                    <p class="mb-0 small">Skema: {{ $asesmen->schema->nama_skema }}</p>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Panduan Asesmen Mandiri:
                        <br>Instruksi: Baca dan pelajari setiap kriteria unjuk kerja (KUK), lalu centang (K) jika Anda merasa kompeten dan (BK) jika Anda merasa belum kompeten. Setelah semua Unit Kompetensi selesai, isilah rekomendasi persetujuan di akhir halaman.
                    </p>

                    @if($isLocked)
                        <div class="alert alert-warning">
                            Formulir APL-02 ini sudah ditinjau asesor pada
                            <strong>{{ \Carbon\Carbon::parse($asesmen->tgl_asesor_setuju)->format('d F Y / H:i') }}</strong>
                            sehingga tidak dapat diubah lagi.
                        </div>
                    @endif

                    @foreach($units as $index => $unit)
                        <div class="mb-4">
                            <!-- Header Unit -->
                            <table class="table table-bordered border-dark mb-0">
                                <tbody>
                                    <tr class="fw-bold">
                                        <td rowspan="2" class="align-middle" width="25%">
                                            Unit Kompetensi {{ $index + 1 }}
                                        </td>
                                        <td width="15%">Kode Unit</td>
                                        <td width="2%">:</td>
                                        <td>{{ $unit->kode_unit }}</td>
                                    </tr>
                                    <tr class="fw-bold">
                                        <td>Judul Unit</td>
                                        <td>:</td>
                                        <td>{{ $unit->judul_unit }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- KUK Table -->
                            <table class="table table-bordered border-dark border-top-0 mb-0">
                                <thead>
                                    <tr class="text-center fw-bold align-middle">
                                        <td class="text-start">Dapatkah Saya ................?</td>
                                        <td width="5%">K</td>
                                        <td width="5%">BK</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Body Elemen and KUK -->
                                    @foreach($unit->elemenKompetensis as $elemen_index => $elemen)
                                        <tr>
                                            <td colspan="3" class="border-bottom-0 pb-1">
                                                {{ $elemen_index + 1 }}. Elemen: {{ $elemen->nama_elemen }}
                                                <br>
                                                &nbsp;&nbsp;&bull; Kriteria Unjuk Kerja:
                                            </td>
                                        </tr>
                                        @foreach($elemen->kriteriaUnjukKerjas as $kuk_index => $kuk)
                                            <tr>
                                                <td class="border-top-0 border-bottom-0 pt-0 pb-1 ps-4">
                                                    {{ $elemen_index + 1 }}.{{ $kuk_index + 1 }} {{ $kuk->pernyataan }}
                                                </td>
                                                <td class="text-center align-middle border-top-0 border-bottom-0">
                                                    <input class="form-check-input" style="width: 1.5em; height: 1.5em;" type="radio" 
                                                        wire:model.live="pilihanKuk.{{ $kuk->id }}" name="kuk_{{ $kuk->id }}" value="K" @disabled($isLocked)>
                                                </td>
                                                <td class="text-center align-middle border-top-0 border-bottom-0">
                                                    <input class="form-check-input" style="width: 1.5em; height: 1.5em;" type="radio" 
                                                        wire:model.live="pilihanKuk.{{ $kuk->id }}" name="kuk_{{ $kuk->id }}" value="BK" @disabled($isLocked)>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <!-- spacer row to close the bottom border per elemen -->
                                        <tr><td colspan="3" class="p-0 border-top-0"></td></tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach

                    <!-- Rekomendasi Section -->
                    <div class="mt-4 table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <td class="bg-light" width="50%">
                                        <strong>Rekomendasi Untuk Asesi:</strong>
                                        <br><br>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" wire:model="rekomendasi_asesi" name="rekomendasi" id="rek_lanjut" value="dilanjutkan" @disabled($isLocked)>
                                            <label class="form-check-label" for="rek_lanjut">
                                                Asesmen dapat dilanjutkan
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" wire:model="rekomendasi_asesi" name="rekomendasi" id="rek_tidak" value="tidak_dilanjutkan" @disabled($isLocked)>
                                            <label class="form-check-label" for="rek_tidak">
                                                Asesmen tidak dapat dilanjutkan
                                            </label>
                                        </div>
                                    </td>
                                    <td width="50%" class="p-0">
                                        <table class="table table-borderless table-sm m-0">
                                            <tr style="border-bottom: 1px solid #dee2e6;">
                                                <td class="bg-light" width="30%"><strong>Asesi :</strong></td>
                                                <td></td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid #dee2e6;">
                                                <td class="bg-light">Nama</td>
                                                <td>{{ $asesmen->user->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid #dee2e6;">
                                                <td class="bg-light">Tanda tangan / Tanggal</td>
                                                <td>
                                                    Telah disetujui pada: <br>
                                                    <span class="badge bg-secondary p-2">
                                                        {{ $asesmen->tgl_asesi_setuju ? \Carbon\Carbon::parse($asesmen->tgl_asesi_setuju)->format('d F Y / H:i') : 'Belum disubmit' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr style="border-bottom: 1px solid #dee2e6;">
                                                <td class="bg-light"><strong>Ditinjau oleh Asesor:</strong></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td class="bg-light">Tanda tangan / Tanggal</td>
                                                <td>
                                                    @if($asesmen->tgl_asesor_setuju)
                                                        Telah ditinjau pada: <br>
                                                        <span class="badge bg-success p-2">
                                                            {{ \Carbon\Carbon::parse($asesmen->tgl_asesor_setuju)->format('d F Y / H:i') }}
                                                        </span>
                                                    @else
                                                        <span class="text-danger fst-italic">Menunggu tinjauan Asesor</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @if(!empty($asesmen->hasil_asesmen))
                                                <tr>
                                                    <td class="bg-light">Hasil Asesmen</td>
                                                    <td>
                                                        @if($asesmen->hasil_asesmen === 'kompeten')
                                                            <span class="badge bg-success">Kompeten (Lulus)</span>
                                                        @else
                                                            <span class="badge bg-danger">Belum Kompeten (Belum Lulus)</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-4 text-end">
                        @if($isLocked)
                            <span class="text-muted fst-italic">APL-02 telah final setelah review asesor.</span>
                        @else
                            <button type="button" wire:click="hitungRekomendasi" class="btn btn-info me-2">
                                <i class="bi bi-magic"></i> Auto-Hitung Rekomendasi
                            </button>

                            <button wire:click="simpan" class="btn btn-primary px-4" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="simpan">
                                    <i class="bi bi-save me-1"></i> Simpan & Kirim APL-02
                                </span>
                                <span wire:loading wire:target="simpan">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Menyimpan...
                                </span>
                            </button>
                        @endif
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- Script for Livewire dispatched events (Toastify integration) -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('toast-success', (event) => {
                const message = event.message || event[0].message || 'Data disimpan';
                if(typeof Toastify === 'function') {
                    Toastify({
                        text: message,
                        duration: 3000,
                        close: true,
                        gravity: "top", // `top` or `bottom`
                        position: "right", // `left`, `center` or `right`
                        style: {
                            background: "linear-gradient(to right, #00b09b, #96c93d)",
                        }
                    }).showToast();
                } else {
                    alert(message);
                }
            });

            Livewire.on('toast-error', (event) => {
                const message = event.message || event[0].message || 'Terjadi kesalahan';
                if(typeof Toastify === 'function') {
                    Toastify({
                        text: message,
                        duration: 3000,
                        close: true,
                        gravity: "top",
                        position: "right",
                        style: {
                            background: "linear-gradient(to right, #b00020, #ff6b6b)",
                        }
                    }).showToast();
                } else {
                    alert(message);
                }
            });
        });
    </script>
</div>
@endsection