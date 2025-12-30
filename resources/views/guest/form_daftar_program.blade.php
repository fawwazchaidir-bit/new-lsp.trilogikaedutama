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

/* Styling untuk kolom yang error (hanya muncul saat validasi) */
.form-control.is-invalid,
.form-select.is-invalid {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.15) !important;
    background-color: rgba(220, 53, 69, 0.03);
}

/* Radio button group yang error */
.radio-group-invalid {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #dc3545;
    box-shadow: 0 0 0 2px rgba(220, 53, 69, 0.15);
    background-color: rgba(220, 53, 69, 0.03);
}

/* Pesan error per field */
.field-error {
    color: #dc3545;
    font-size: 0.875rem;
    margin-top: 4px;
    display: none;
}

.field-error.show {
    display: block;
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
                                    <div class="mb-4 bg-warning" id="persetujuan-wrapper">
                                        <div class="form-check ">
                                            <input type="checkbox" class="form-check-input" id="persetujuan"
                                                onchange="toggleSubmitButton()" autocomplete="off">
                                            <label class="form-check-label" for="persetujuan"><u><strong>Saya menyetujui
                                                    keikutsertaan
                                                    saya dalam program ini</u>.</strong> Saya memahami dan menyetujui bahwa informasi
                                                yang
                                                saya
                                                berikan akan dijaga kerahasiaannya</label>
                                        </div>
                                        <div class="consent-error" id="consentError">
                                            <i class="bi bi-exclamation-circle me-1"></i>Harap centang persetujuan untuk melanjutkan pendaftaran.
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary-2 px-3" id="submitBtn"
                                        disabled>Kirim</button>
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

        // Fungsi untuk membuat/menampilkan pesan error pada field
        function showFieldError(field, message) {
            // Cari atau buat element error
            let errorEl = field.parentElement.querySelector('.field-error');
            if (!errorEl) {
                errorEl = document.createElement('div');
                errorEl.className = 'field-error';
                field.parentElement.appendChild(errorEl);
            }
            errorEl.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>' + message;
            errorEl.classList.add('show');
            field.classList.add('is-invalid');
        }

        // Fungsi untuk menghapus pesan error pada field
        function clearFieldError(field) {
            const errorEl = field.parentElement.querySelector('.field-error');
            if (errorEl) {
                errorEl.classList.remove('show');
            }
            field.classList.remove('is-invalid');
        }

        // Fungsi untuk menghapus semua error
        function clearAllErrors() {
            document.querySelectorAll('.field-error').forEach(el => el.classList.remove('show'));
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.radio-group-invalid').forEach(el => el.classList.remove('radio-group-invalid'));
        }

        // Fungsi utama validasi form saat submit
        function validateForm(event) {
            // Hapus semua error sebelumnya
            clearAllErrors();

            let firstInvalidField = null;
            let isValid = true;

            // Daftar field yang wajib diisi
            const requiredFields = [
                { name: 'program_schedule_id', label: 'Jadwal', type: 'select' },
                { name: 'email', label: 'Email', type: 'input' },
                { name: 'nama', label: 'Nama Lengkap', type: 'input' },
                { name: 'tempat_lahir', label: 'Tempat Lahir', type: 'input' },
                { name: 'tgl_lahir', label: 'Tanggal Lahir', type: 'input' },
                { name: 'jenis_kelamin', label: 'Jenis Kelamin', type: 'radio' },
                { name: 'alamat_ktp', label: 'Alamat KTP', type: 'textarea' },
                { name: 'alamat_domisili', label: 'Alamat Sekarang', type: 'textarea' },
                { name: 'no_hp', label: 'Nomor Telepon', type: 'input' },
                { name: 'pendidikan', label: 'Pendidikan Terakhir', type: 'select' },
                { name: 'nama_sekolah', label: 'Sekolah / Universitas', type: 'input' },
                { name: 'profesi', label: 'Profesi / Jabatan', type: 'input' },
                { name: 'instansi', label: 'Perusahaan / Organisasi', type: 'input' },
            ];

            requiredFields.forEach(function(fieldInfo) {
                if (fieldInfo.type === 'radio') {
                    // Untuk radio button
                    const radios = document.querySelectorAll('input[name="' + fieldInfo.name + '"]');
                    let radioChecked = false;
                    radios.forEach(function(radio) {
                        if (radio.checked) radioChecked = true;
                    });

                    if (!radioChecked) {
                        isValid = false;
                        const radioGroup = radios[0].closest('.d-flex');
                        if (radioGroup) {
                            radioGroup.classList.add('radio-group-invalid');
                            // Tambah pesan error di bawah radio group
                            let errorEl = radioGroup.parentElement.querySelector('.field-error');
                            if (!errorEl) {
                                errorEl = document.createElement('div');
                                errorEl.className = 'field-error';
                                radioGroup.parentElement.appendChild(errorEl);
                            }
                            errorEl.innerHTML = '<i class="bi bi-exclamation-circle me-1"></i>Kolom ' + fieldInfo.label + ' harus diisi terlebih dahulu';
                            errorEl.classList.add('show');
                        }
                        if (!firstInvalidField) {
                            firstInvalidField = radios[0];
                        }
                    }
                } else {
                    // Untuk input, select, textarea
                    const field = document.querySelector('[name="' + fieldInfo.name + '"]');
                    if (field) {
                        let isEmpty = false;
                        
                        if (fieldInfo.type === 'select') {
                            isEmpty = field.value === '' || (field.selectedIndex === 0 && field.options[0].disabled);
                        } else {
                            isEmpty = field.value.trim() === '';
                        }

                        if (isEmpty) {
                            isValid = false;
                            showFieldError(field, 'Kolom ' + fieldInfo.label + ' harus diisi terlebih dahulu');
                            if (!firstInvalidField) {
                                firstInvalidField = field;
                            }
                        }
                    }
                }
            });

            // Cek checkbox persetujuan
            const checkBox = document.getElementById("persetujuan");
            if (!checkBox.checked) {
                isValid = false;
                const wrapper = document.getElementById("persetujuan-wrapper");
                const errorMsg = document.getElementById("consentError");
                wrapper.classList.add('is-invalid');
                errorMsg.classList.add('show');
                if (!firstInvalidField) {
                    firstInvalidField = checkBox;
                }
            }

            // Jika ada field yang invalid, scroll ke field tersebut
            if (!isValid && firstInvalidField) {
                event.preventDefault();
                firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                // Focus ke field setelah scroll selesai
                setTimeout(function() {
                    if (firstInvalidField.type !== 'radio') {
                        firstInvalidField.focus();
                    }
                }, 500);
                return false;
            }

            return true;
        }

        // Jalankan saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Tambahkan event listener ke form
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', validateForm);
            }

            // Hapus error saat user mulai mengisi field
            const allInputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="date"], textarea, select');
            allInputs.forEach(function(input) {
                input.addEventListener('input', function() {
                    clearFieldError(this);
                });
                input.addEventListener('change', function() {
                    clearFieldError(this);
                });
            });

            // Hapus error saat radio button dipilih
            const radioInputs = document.querySelectorAll('input[name="jenis_kelamin"]');
            radioInputs.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    const radioGroup = this.closest('.d-flex');
                    if (radioGroup) {
                        radioGroup.classList.remove('radio-group-invalid');
                        const errorEl = radioGroup.parentElement.querySelector('.field-error');
                        if (errorEl) {
                            errorEl.classList.remove('show');
                        }
                    }
                });
            });
        });
    </script>
@endsection
