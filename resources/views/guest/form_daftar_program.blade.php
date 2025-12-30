@extends('layouts.front.main')
@php
    // Meta Pixel: Lead event - user membuka form pendaftaran
    $metaPixelEvent = 'Lead';
    $metaPixelData = [
        'content_name' => 'Form Pendaftaran - ' . $program->title,
        'content_category' => 'registration',
        'content_ids' => [(string) $program->id],
        'value' => $program->harga,
        'currency' => 'IDR',
    ];
    
    // Get schedule_id from URL parameter
    $selectedScheduleId = request()->query('schedule_id');
@endphp
@section('style')
<style>
/* Enhanced form styling - visible borders */
.form-control,
.form-select {
    border: 1px solid #333 !important;
    border-radius: 6px;
}

.form-control:focus,
.form-select:focus {
    border-color: #8C1007 !important;
    box-shadow: 0 0 0 2px rgba(140, 16, 7, 0.15) !important;
}

.form-check-input {
    border: 2px solid #333 !important;
    width: 1.2em;
    height: 1.2em;
}

.form-check-input:checked {
    background-color: #8C1007;
    border-color: #8C1007 !important;
}

.form-check-input:focus {
    box-shadow: 0 0 0 2px rgba(140, 16, 7, 0.15);
}

textarea.form-control {
    min-height: 80px;
}

/* Highlight merah tipis untuk kolom yang kosong/belum diisi */
.form-control.form-empty,
.form-select.form-empty {
    border-color: #e74c3c !important;
    box-shadow: 0 0 0 2px rgba(231, 76, 60, 0.15) !important;
    background-color: rgba(231, 76, 60, 0.03);
}

/* Label dengan tanda kolom belum diisi */
.form-empty-label {
    color: #e74c3c;
}

/* Radio button group yang belum dipilih */
.radio-group-empty {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #e74c3c;
    box-shadow: 0 0 0 2px rgba(231, 76, 60, 0.15);
    background-color: rgba(231, 76, 60, 0.03);
}

/* Hilangkan highlight saat fokus dan sudah diisi */
.form-control:not(.form-empty):focus,
.form-select:not(.form-empty):focus {
    border-color: #8C1007 !important;
    box-shadow: 0 0 0 2px rgba(140, 16, 7, 0.15) !important;
    background-color: #fff;
}

/* Consent checkbox styling */
#persetujuan-wrapper {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #f9f9f9;
}

#persetujuan-wrapper.is-invalid {
    border-color: #dc3545;
    background: #fff5f5;
}

.consent-error {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 8px;
    display: none;
}

.consent-error.show {
    display: block;
}
</style>
@endsection
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('page.home') }}">Home</a></li>
                        <li><a href="{{ route('page.programs') }}">Program</a></li>
                        <li class="current">Formulir Pendaftaran</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section ">
            <div class="container-fluid">
                <div class="row px-1">
                    <div class="col-12 col-lg-9 mx-auto mb-5">
                        <div class="card shadow">
                            <!-- <img src="https://dummyimage.com/800x200" alt="" class="img-fluid rounded-top"> -->
                            <div class="card-header text-bg-primary-2 p-4">
                                <h3 class="card-title">Formulir Pendaftaran</h3>
                                <p class="card-text mb-3">Silahkan isi formulir berikut ini untuk mendaftar di program
                                    ( {{ $program->title }} )</p>
                            </div>

                            @if ($programClosed ?? false)
                                <div class="alert alert-warning m-4 d-flex align-items-center" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                                    <div>
                                        <strong>Pendaftaran Ditutup!</strong><br>
                                        Mohon maaf, pendaftaran untuk program <strong>{{ $program->title }}</strong> saat
                                        ini sudah ditutup.
                                        Silakan hubungi kami untuk informasi lebih lanjut atau cek program lainnya.
                                    </div>
                                </div>
                            @endif

                            <!-- <div class="text-bg-primary-2 p-2"></div> -->
                            <form action="{{ route('pesan.program.store') }}" method="POST"
                                @if ($programClosed ?? false) style="pointer-events: none; opacity: 0.5;" @endif>
                                @csrf
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <input type="hidden" name="id_program" value="{{ $program->id }}">
                                {{-- pilih jadwal start --}}
                                <div class="card-body p-4 border-bottom">
                                    <h5 class="mb-3">📅 Pilih Jadwal</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Jadwal *</label>

                                        @php
                                            use Carbon\Carbon;
                                            $now = Carbon::now();
                                        @endphp

                                        <select name="program_schedule_id" class="form-select" required>
                                            <option value="" disabled {{ !$selectedScheduleId ? 'selected' : '' }}>Pilih jadwal</option>

                                            @foreach ($schedules as $schedule)
                                                @php
                                                    $isExpired =
                                                        $schedule->end_time &&
                                                        Carbon::parse($schedule->end_time)->lt($now);
                                                    $isSelected = $selectedScheduleId == $schedule->id;
                                                @endphp

                                                <option value="{{ $schedule->id }}" 
                                                    {{ $isExpired ? 'disabled' : '' }}
                                                    {{ $isSelected && !$isExpired ? 'selected' : '' }}>
                                                    {{ optional($schedule->start_time)->format('d M Y H:i') }}
                                                    -
                                                    {{ optional($schedule->end_time)->format('d M Y H:i') }}
                                                    {{ $isExpired ? '(Ditutup)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                {{-- pilih jadwal end --}}

                                {{-- data diri peserta start --}}
                                <div class="card-body p-4 border-bottom">
                                    <h5 class="mb-3">👤 Data Peserta</h5>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Email *</label>
                                            <input type="email" name="email" class="form-control" placeholder="Contoh: nama@email.com" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Nama Lengkap *</label>
                                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap sesuai KTP" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Tempat Lahir *</label>
                                            <input type="text" name="tempat_lahir" class="form-control" placeholder="Contoh: Jakarta">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Tanggal Lahir *</label>
                                            <input type="date" name="tgl_lahir" class="form-control">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Jenis Kelamin *</label>
                                            <div class="d-flex gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                        value="L">
                                                    <label class="form-check-label">Laki-laki</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                        value="P">
                                                    <label class="form-check-label">Perempuan</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Alamat KTP *</label>
                                            <textarea name="alamat_ktp" class="form-control" placeholder="Masukkan alamat lengkap sesuai yang tertera di KTP" required></textarea>
                                            <div id="alamatKTPhelp" class="form-text">Di isi dengan alamat lengkap, sesuai
                                                alamat yang tertera di KTP.
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Alamat Sekarang *</label>
                                            <textarea name="alamat_domisili" class="form-control" placeholder="Masukkan alamat domisili saat ini (Lengkap dengan RT/RW dan Kode Pos)" required></textarea>
                                            <div id="alamatDomisiliHelp" class="form-text">Di isi dengan alamat lengkap,
                                                sesuai alamat tempat tinggal sekarang. <strong>untuk keperluan pengiriman sertifikat, harap lengkap hingga kode pos.</strong></div>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Nomor Telepon *</label>
                                            <input type="text" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required>
                                            <div id="noHpHelp" class="form-text">Di isi dengan nomor telepon yang aktif.
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Pendidikan Terakhir *</label>
                                            <select class="form-select" name="pendidikan" required>
                                                <option value="" disabled selected>Pilih...</option>
                                                <option value="SD">SD</option>
                                                <option value="SMP">SMP</option>
                                                <option value="SMA/Sederajat">SMA/Sederajat</option>
                                                <option value="D1">D1</option>
                                                <option value="D2">D2</option>
                                                <option value="D3">D3</option>
                                                <option value="D4">D4</option>
                                                <option value="S1">S1</option>
                                                <option value="S2">S2</option>
                                                <option value="S3">S3</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Sekolah / Universitas *</label>
                                            <input type="text" name="nama_sekolah" class="form-control" placeholder="Contoh: Universitas Gadjah Mada" required>
                                            <div id="sekolahHelp" class="form-text">Di isi dengan prosesi / jabatan yang
                                                sekarang.
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Profesi / Jabatan *</label>
                                            <input type="text" name="profesi" class="form-control" placeholder="Contoh: Manager Operasional / Mahasiswa" required>
                                            <div id="profesiHelp" class="form-text">Di isi dengan prosesi / jabatan yang
                                                sekarang.
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Perusahaan / Organisasi *</label>
                                            <input type="text" name="instansi" class="form-control" placeholder="Contoh: PT. Maju Bersama / Instansi Pemerintahan" required>
                                            <div id="instansiHelp" class="form-text">Di isi dengan nama perusahaan
                                                sekarang
                                                bekerja.</div>
                                        </div>

                                </div>
                                </div>

                                <div class="card-body p-4 border-bottom">
                                    <div class="mb-4 payment text-bg-primary-2 p-4 rounded">
                                        <label for="" class="form-label fs-5">Metode Pembayaran *</label>
                                        <div class="form-text text-light mb-2" style="opacity: 0.9;">Harap memilih salah satu</div>
                                        <div class="d-flex gap-3 mb-2">
                                            <input type="radio" class="btn-check" id="success-outlined"
                                                autocomplete="off" checked name="harga" value="FULL">
                                            <label class="btn btn-outline-light" for="success-outlined">Full payment Rp
                                                {{ number_format($program->harga, 0, ',', '.') }}</label>
                                            @if ($program->harga_dp > 10000)
                                                <input type="radio" class="btn-check" id="danger-outlined"
                                                    autocomplete="off" name="harga" value="DP">
                                                <label class="btn btn-outline-light" for="danger-outlined">DP Down payment
                                                    Rp
                                                    {{ number_format($program->harga_dp, 0, ',', '.') }}</label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="mb-4" id="persetujuan-wrapper">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="persetujuan"
                                                onchange="toggleSubmitButton()" autocomplete="off">
                                            <label class="form-check-label" for="persetujuan"><u>Saya menyetujui
                                                    keikutsertaan
                                                    saya dalam program ini</u>. Saya memahami dan menyetujui bahwa informasi
                                                yang
                                                saya
                                                berikan akan dijaga kerahasiaannya</label>
                                        </div>
                                        <div class="consent-error" id="consentError">
                                            <i class="bi bi-exclamation-circle me-1"></i>Harap centang persetujuan untuk melanjutkan pendaftaran.
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary-2 px-3" id="submitBtn"
                                        disabled onclick="return validateConsent()">Kirim</button>
                                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>


    </main>
@endsection
@section('script')
    <script>
        // Fungsi untuk toggle submit button berdasarkan checkbox persetujuan
        function toggleSubmitButton() {
            let checkBox = document.getElementById("persetujuan");
            let submitButton = document.getElementById("submitBtn");
            let wrapper = document.getElementById("persetujuan-wrapper");
            let errorMsg = document.getElementById("consentError");

            // Jika checkbox dicentang, tombol aktif dan hapus error
            submitButton.disabled = !checkBox.checked;
            
            if (checkBox.checked) {
                wrapper.classList.remove('is-invalid');
                errorMsg.classList.remove('show');
            }
        }
        
        function validateConsent() {
            let checkBox = document.getElementById("persetujuan");
            let wrapper = document.getElementById("persetujuan-wrapper");
            let errorMsg = document.getElementById("consentError");
            
            if (!checkBox.checked) {
                wrapper.classList.add('is-invalid');
                errorMsg.classList.add('show');
                wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return false;
            }
            return true;
        }

        // Fungsi untuk mengecek dan menandai kolom kosong
        function checkEmptyFields() {
            // Cek semua input text, email, date, dan textarea
            const textInputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="date"], textarea');
            textInputs.forEach(function(input) {
                if (input.value.trim() === '') {
                    input.classList.add('form-empty');
                } else {
                    input.classList.remove('form-empty');
                }
            });

            // Cek semua select
            const selects = document.querySelectorAll('select');
            selects.forEach(function(select) {
                // Jika value kosong atau masih di posisi default "Pilih..."
                if (select.value === '' || select.selectedIndex === 0 && select.options[0].disabled) {
                    select.classList.add('form-empty');
                } else {
                    select.classList.remove('form-empty');
                }
            });

            // Cek radio button jenis kelamin
            const radioGroup = document.querySelector('.d-flex.gap-4');
            const radioInputs = document.querySelectorAll('input[name="jenis_kelamin"]');
            let radioChecked = false;
            radioInputs.forEach(function(radio) {
                if (radio.checked) {
                    radioChecked = true;
                }
            });
            
            if (radioGroup) {
                if (!radioChecked) {
                    radioGroup.classList.add('radio-group-empty');
                } else {
                    radioGroup.classList.remove('radio-group-empty');
                }
            }
        }

        // Jalankan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Cek kolom kosong saat halaman pertama kali dimuat
            checkEmptyFields();

            // Tambahkan event listener untuk setiap input
            const allInputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="date"], textarea, select');
            allInputs.forEach(function(input) {
                // Hilangkan highlight saat user mulai mengisi
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.remove('form-empty');
                    } else {
                        this.classList.add('form-empty');
                    }
                });

                // Untuk select, gunakan event change
                input.addEventListener('change', function() {
                    if (this.tagName === 'SELECT') {
                        if (this.value !== '' && !(this.selectedIndex === 0 && this.options[0].disabled)) {
                            this.classList.remove('form-empty');
                        } else {
                            this.classList.add('form-empty');
                        }
                    }
                });

                // Juga hilangkan highlight saat focus untuk UX yang lebih baik
                input.addEventListener('focus', function() {
                    // Tidak langsung hilangkan, biarkan user mengisi dulu
                });

                // Cek lagi saat blur/kehilangan focus
                input.addEventListener('blur', function() {
                    if (this.value.trim() === '') {
                        this.classList.add('form-empty');
                    } else {
                        this.classList.remove('form-empty');
                    }
                });
            });

            // Event listener untuk radio button jenis kelamin
            const radioInputs = document.querySelectorAll('input[name="jenis_kelamin"]');
            radioInputs.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    const radioGroup = document.querySelector('.d-flex.gap-4');
                    if (radioGroup) {
                        radioGroup.classList.remove('radio-group-empty');
                    }
                });
            });
        });
    </script>
@endsection
