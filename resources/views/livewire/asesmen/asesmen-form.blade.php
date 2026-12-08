<div class="container-fluid" style="position: relative;">
    @php
        // Inject toastify script and standard styles if needed
        $hasBK = in_array('BK', $pilihanKuk);
        $isLocked = !empty($asesmen->tgl_asesor_setuju);
    @endphp

    <div class="row">
        <div class="col-12">
            <!-- Header Card Utama -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-white"><i class="bi bi-card-checklist me-2"></i> FR.APL.02. ASESMEN MANDIRI
                    </h4>
                </div>
                <div class="card-body mt-4">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th style="width: 25%" class="bg-light">Skema Sertifikasi</th>
                                <td style="width: 5%">Judul</td>
                                <td style="width: 2%">:</td>
                                <td class="fw-bold">
                                    {{ $asesmen->schema->judul ?? $asesmen->schema->nama_skema ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">(KKNI/Okupasi/Klaster)</th>
                                <td>Nomor</td>
                                <td>:</td>
                                <td class="fw-bold">
                                    {{ $asesmen->schema->nomor ?? $asesmen->schema->kode_skema ?? 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Card Panduan -->
            <div class="card mb-4 bg-light-info border-info">
                <div class="card-body">
                    <h5 class="fw-bold text-info"><i class="bi bi-info-circle me-1"></i> PANDUAN ASESMEN MANDIRI</h5>
                    <strong>Instruksi:</strong>
                    <ul class="mb-0 ps-3">
                        <li>Baca dan pelajari setiap kriteria unjuk kerja (KUK) di kolom sebelah kiri.</li>
                        <li>Beri tanda centang (K) jika Anda merasa kompeten, dan (BK) jika Anda merasa belum kompeten.
                        </li>
                        <li>Isi deskripsi / penjelasan pada kolom "Bukti Pendukung" sebagai referensi bukti yang relevan
                            dari Anda. (Maksimal 255 Karakter)</li>
                    </ul>
                </div>
            </div>

            @if($isLocked)
                <div class="alert alert-warning shadow-sm">
                    <i class="bi bi-lock-fill me-1"></i> Formulir APL-02 ini sudah ditinjau asesor pada
                    <strong>{{ \Carbon\Carbon::parse($asesmen->tgl_asesor_setuju)->format('d F Y / H:i') }}</strong>
                    sehingga tidak dapat diubah lagi.
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form wire:submit.prevent="simpan">
                @foreach($units as $index => $unit)
                    <div class="card mb-4 shadow-sm">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="card-title text-white fw-bold m-0">Unit Kompetensi {{ $index + 1 }}:
                                {{ $unit->kode ?? $unit->kode_unit }} - {{ $unit->judul ?? $unit->judul_unit }}</h5>
                        </div>
                        <div class="card-body p-0 table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <thead class="text-center align-middle bg-light">
                                    <tr>
                                        <th style="width: 50%;" rowspan="2">Dapatkah Saya ................?</th>
                                        <th style="width: 10%;" colspan="2">Penilaian</th>
                                        <th style="width: 40%;" rowspan="2">Bukti yang Relevan/Bukti Pendukung <br><small
                                                class="text-muted fw-normal">(Deskripsikan Berkas Anda)</small></th>
                                    </tr>
                                    <tr>
                                        <th style="width: 5%">K</th>
                                        <th style="width: 5%">BK</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($unit->elemenKompetensis as $elemen_index => $elemen)
                                        <tr class="table-info fw-bold">
                                            <td colspan="4">Elemen {{ $elemen_index + 1 }}:
                                                {{ $elemen->nama ?? $elemen->nama_elemen }}</td>
                                        </tr>
                                        @foreach($elemen->kriteriaUnjukKerjas as $kuk_index => $kuk)
                                            <tr>
                                                <td class="ps-4">
                                                    <strong>Kriteria Unjuk Kerja:</strong> <br>
                                                    <span class="">{{ $elemen_index + 1 }}.{{ $kuk_index + 1 }}
                                                        {{ $kuk->deskripsi ?? $kuk->pernyataan }}</span>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input class="form-check-input border-success"
                                                        style="width: 1.5em; height: 1.5em; cursor: pointer;" type="radio"
                                                        wire:model.live="pilihanKuk.{{ $kuk->id }}" name="kuk_{{ $kuk->id }}"
                                                        value="K" @disabled($isLocked)>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input class="form-check-input border-danger"
                                                        style="width: 1.5em; height: 1.5em; cursor: pointer;" type="radio"
                                                        wire:model.live="pilihanKuk.{{ $kuk->id }}" name="kuk_{{ $kuk->id }}"
                                                        value="BK" @disabled($isLocked)>
                                                </td>
                                                <td class="align-middle px-3">
                                                    <textarea class="form-control"
                                                        placeholder="Deskripsikan dokumen/bukti kompetensi Anda.." maxlength="255"
                                                        rows="2" wire:model.defer="buktiKuk.{{ $kuk->id }}"
                                                        @disabled($isLocked)></textarea>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach

                <!-- Pilihan Aksi -->
                <div class="text-end mb-4">
                    @if($isLocked)
                        <a href="#" class="btn btn-secondary px-4"><i class="bi bi-arrow-left"></i> Kembali</a>
                    @else
                        <button type="submit" class="btn btn-primary px-4 fw-bold" wire:loading.attr="disabled">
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
            </form>
        </div>
    </div>

    <!-- Script for Livewire dispatched events (Toastify integration) -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('toast-success', (event) => {
                const message = event.message || event[0].message || 'Data disimpan';
                if (typeof Toastify === 'function') {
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
                if (typeof Toastify === 'function') {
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