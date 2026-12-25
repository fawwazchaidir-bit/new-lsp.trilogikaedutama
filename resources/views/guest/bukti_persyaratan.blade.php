@extends('layouts.admin.main')
@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12">
                <h3>Form Application 01 <br>Permohonan Sertifikasi Kompetensi</h3>
                <p class="text-subtitle text-muted">Rincian Data Pemohon Sertifikasi.
                    Pada bagian ini, unggah scan Ijazah, Surat Pengalaman Kerja, KTP, Pas Foto 3x4, dan Curriculum Vitae.</p>
            </div>
        </div>
    </div>

    <section class="section">
        <form id="form-bukti" method="POST" enctype="multipart/form-data"
            action="{{ $datas->isEmpty() ? route('bukti.persyaratan.store') : route('bukti.persyaratan.update') }}"
            data-maks-kb="{{ \App\Models\BuktiPersyaratan::MAKS_KB }}"
            data-maks-label="{{ \App\Models\BuktiPersyaratan::MAKS_LABEL }}">
            @csrf
            @if ($datas->isNotEmpty())
                @method('PATCH')
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <h6 class="mt-3">Bukti Persyaratan</h6>
                    <hr>
                    <p class="js-saja" hidden>Berkas langsung tersimpan begitu dipilih. Bila kelima dokumen sudah
                        tersimpan, tekan <strong>Kirim Bukti Persyaratan</strong>.</p>
                    <noscript>
                        <p>Pilih berkas, lalu tekan <strong>Kirim Bukti Persyaratan</strong> untuk menyimpannya.</p>
                    </noscript>

                    <div class="row">
                        @foreach (\App\Models\BuktiPersyaratan::JENIS as $jenis => $label)
                            @php
                                $bukti = $datas->get($jenis);
                                $ada = (bool) $bukti?->adaBerkas();
                                $penilaian = [
                                    'pending' => ['Pending', 'bg-warning text-dark'],
                                    'memenuhi_syarat' => ['Diterima', 'bg-success'],
                                    'tidak_memenuhi_syarat' => ['Ditolak', 'bg-danger'],
                                ][$ada ? $bukti->status : ''] ?? null;
                            @endphp
                            <div class="col-12 col-md-6 mb-3">
                                <div class="dokumen border rounded p-3 h-100" data-jenis="{{ $jenis }}"
                                    data-label="{{ $label }}" data-url="{{ route('bukti.persyaratan.unggah', $jenis) }}"
                                    data-ada="{{ $ada ? '1' : '0' }}"
                                    data-diterima="{{ $ada && $bukti->status === 'memenuhi_syarat' ? '1' : '0' }}">
                                    <label for="berkas-{{ $jenis }}" class="form-label fw-bold mb-0">{{ $label }}</label>
                                    <small class="text-muted d-block mb-2">{{ \App\Models\BuktiPersyaratan::KETERANGAN_FILE }}</small>

                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span aria-live="polite">
                                            <span class="badge status {{ $ada ? 'bg-success' : 'bg-secondary' }}">{{ $ada ? '✓ Tersimpan' : 'Belum diunggah' }}</span>
                                        </span>
                                        <span class="badge penilaian {{ $penilaian[1] ?? '' }}" @if (! $penilaian) hidden @endif>{{ $penilaian[0] ?? '' }}</span>
                                        <a class="btn btn-sm btn-outline-primary lihat" target="_blank" rel="noopener"
                                            href="{{ $ada ? route('bukti.persyaratan.lihat', $bukti->id) : '' }}"
                                            @if (! $ada) hidden @endif>
                                            <i class="bi bi-eye" aria-hidden="true"></i> Lihat Dokumen
                                        </a>
                                    </div>

                                    <input type="hidden" name="type[{{ $loop->index }}]" value="{{ $jenis }}">
                                    <input class="form-control" type="file" id="berkas-{{ $jenis }}"
                                        name="file[{{ $loop->index }}]"
                                        accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png">

                                    <progress class="kemajuan w-100 mt-2" max="100" value="0" hidden
                                        aria-label="Kemajuan unggah {{ $label }}"></progress>
                                    <div class="keterangan-gagal text-danger small mt-2" role="alert"></div>
                                    <div class="berkas-lama text-muted small" hidden>Berkas sebelumnya masih tersimpan.</div>
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2 coba-lagi" hidden>Coba lagi</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex flex-wrap justify-content-end gap-2 mt-2">
                        <a href="{{ route('apl-01.index') }}" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Kirim Bukti Persyaratan</button>
                    </div>
                </div>
            </div>
        </form>
    </section>
</div>
@endsection

@section('script')
<script>
(function () {
    var form = document.getElementById('form-bukti');
    if (!form || !window.FormData || !window.XMLHttpRequest) {
        return;
    }

    var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var maksByte = Number(form.getAttribute('data-maks-kb')) * 1024;
    var maksLabel = form.getAttribute('data-maks-label');
    var tombolKirim = form.querySelector('button[type="submit"]');
    var berjalan = 0;
    var gagal = {};

    var PESAN_SESI = 'Sesi Anda berakhir. Muat ulang halaman, lalu masuk lagi. Dokumen yang sudah tersimpan tidak hilang.';
    var PESAN_SERING = 'Terlalu banyak unggahan. Tunggu satu menit, lalu coba lagi.';

    // Dibulatkan ke atas, sama dengan pesan dari server.
    function ukuran(byte) {
        return (Math.ceil(byte / 1048576 * 10) / 10).toFixed(1).replace('.', ',') + ' MB';
    }

    function formatSah(berkas) {
        return /\.(pdf|jpe?g|png)$/i.test(berkas.name)
            || ['application/pdf', 'image/jpeg', 'image/png'].indexOf(berkas.type) !== -1;
    }

    function siapkan(kartu) {
        var label = kartu.getAttribute('data-label');
        var jenis = kartu.getAttribute('data-jenis');
        var input = kartu.querySelector('input[type="file"]');
        var status = kartu.querySelector('.status');
        var penilaian = kartu.querySelector('.penilaian');
        var lihat = kartu.querySelector('.lihat');
        var kemajuan = kartu.querySelector('.kemajuan');
        var keterangan = kartu.querySelector('.keterangan-gagal');
        var berkasLama = kartu.querySelector('.berkas-lama');
        var cobaLagi = kartu.querySelector('.coba-lagi');
        var terakhir = null;

        var pesanUkuran = function (berkas) {
            return label + ' belum tersimpan: ukuran berkas ' + ukuran(berkas.size) + ', maksimal ' + maksLabel + '.';
        };
        var pesanFormat = label + ' belum tersimpan: gunakan PDF, JPG, atau PNG.';
        var pesanGangguan = label + ' belum tersimpan karena gangguan. Coba lagi.';

        function setStatus(teks, kelas) {
            status.className = 'badge status ' + kelas;
            status.textContent = teks;
        }

        // Dokumen lama (bila ada) tetap tampil; yang berubah hanya status unggahan ini.
        function tampilkanGagal(pesan, bisaDiulang) {
            gagal[jenis] = label;
            setStatus('✗ Gagal', 'bg-danger');
            keterangan.textContent = pesan;
            berkasLama.hidden = kartu.getAttribute('data-ada') !== '1' || pesan === PESAN_SESI;
            cobaLagi.hidden = !bisaDiulang;
        }

        function tampilkanTersimpan(data) {
            delete gagal[jenis];
            berkasLama.hidden = true;
            kartu.setAttribute('data-ada', '1');
            kartu.setAttribute('data-diterima', '0');
            setStatus('✓ Tersimpan', 'bg-success');
            penilaian.className = 'badge penilaian bg-warning text-dark';
            penilaian.textContent = 'Pending';
            penilaian.hidden = false;
            // Alamatnya sama untuk berkas pengganti: beri penanda supaya browser tidak menampilkan salinan lama.
            lihat.href = data.lihat + '?v=' + Date.now();
            lihat.hidden = false;
        }

        function selesai() {
            berjalan -= 1;
            tombolKirim.disabled = berjalan > 0;
            kemajuan.hidden = true;
            input.disabled = false;
            // Supaya tidak terkirim lagi lewat tombol kirim; "Coba lagi" memakai salinan di memori.
            input.value = '';
        }

        function unggah(berkas) {
            var xhr = new XMLHttpRequest();
            var data = new FormData();

            terakhir = berkas;
            berjalan += 1;
            tombolKirim.disabled = true;
            input.disabled = true;
            cobaLagi.hidden = true;
            keterangan.textContent = '';
            berkasLama.hidden = true;
            kemajuan.value = 0;
            kemajuan.hidden = false;
            setStatus('Sedang mengunggah…', 'bg-info text-dark');

            data.append('file', berkas);
            xhr.open('POST', kartu.getAttribute('data-url'));
            xhr.setRequestHeader('X-CSRF-TOKEN', token);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.setRequestHeader('Accept', 'application/json');
            xhr.timeout = 180000;

            xhr.upload.onprogress = function (e) {
                if (e.lengthComputable) {
                    kemajuan.value = Math.round(e.loaded / e.total * 100);
                }
            };

            xhr.onload = function () {
                var balasan = null;
                try {
                    balasan = JSON.parse(xhr.responseText);
                } catch (e) {
                    balasan = null;
                }
                selesai();

                // Hanya balasan sukses dari server yang boleh menulis "Tersimpan".
                if (xhr.status === 200 && balasan && balasan.jenis === jenis && balasan.lihat) {
                    tampilkanTersimpan(balasan);
                } else if (xhr.status === 422 && balasan && balasan.message) {
                    tampilkanGagal(balasan.message, false);
                } else if (xhr.status === 413) {
                    tampilkanGagal(pesanUkuran(berkas), false);
                } else if (xhr.status === 401 || xhr.status === 419) {
                    tampilkanGagal(PESAN_SESI, false);
                } else if (xhr.status === 429) {
                    tampilkanGagal(PESAN_SERING, true);
                } else {
                    tampilkanGagal(pesanGangguan, true);
                }
            };

            xhr.onerror = xhr.ontimeout = xhr.onabort = function () {
                selesai();
                tampilkanGagal(pesanGangguan, true);
            };

            xhr.send(data);
        }

        input.addEventListener('change', function () {
            var berkas = input.files && input.files[0];
            if (!berkas) {
                return;
            }

            if (!formatSah(berkas)) {
                terakhir = null;
                input.value = '';
                tampilkanGagal(pesanFormat, false);
                return;
            }
            if (berkas.size > maksByte) {
                terakhir = null;
                input.value = '';
                tampilkanGagal(pesanUkuran(berkas), false);
                return;
            }
            if (kartu.getAttribute('data-diterima') === '1'
                && !window.confirm('Dokumen ini sudah diterima admin. Mengganti berkas membuatnya harus diperiksa ulang. Lanjutkan?')) {
                input.value = '';
                return;
            }

            unggah(berkas);
        });

        cobaLagi.addEventListener('click', function () {
            if (terakhir) {
                unggah(terakhir);
            }
        });
    }

    Array.prototype.forEach.call(form.querySelectorAll('.dokumen'), siapkan);
    Array.prototype.forEach.call(form.querySelectorAll('.js-saja'), function (el) {
        el.hidden = false;
    });

    form.addEventListener('submit', function (e) {
        var daftar = Object.keys(gagal).map(function (jenis) { return gagal[jenis]; });

        if (berjalan > 0 || (daftar.length && !window.confirm(
            'Unggahan berikut gagal: ' + daftar.join(', ') + '. Kirim dengan berkas yang sudah tersimpan?'))) {
            e.preventDefault();
        }
    });

    window.addEventListener('beforeunload', function (e) {
        if (berjalan > 0) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
})();
</script>
@endsection
