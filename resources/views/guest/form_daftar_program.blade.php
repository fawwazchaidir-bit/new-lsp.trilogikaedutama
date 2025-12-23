@extends('layouts.front.main')
@php
    // Meta Pixel: Lead event - user membuka form pendaftaran
    $metaPixelEvent = 'Lead';
    $metaPixelData = [
        'content_name' => 'Form Pendaftaran - ' . $program->title,
        'content_category' => 'registration',
        'content_ids' => [(string)$program->id],
        'value' => $program->harga,
        'currency' => 'IDR',
    ];
@endphp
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

                            @if($programClosed ?? false)
                                <div class="alert alert-warning m-4 d-flex align-items-center" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                                    <div>
                                        <strong>Pendaftaran Ditutup!</strong><br>
                                        Mohon maaf, pendaftaran untuk program <strong>{{ $program->title }}</strong> saat ini sudah ditutup. 
                                        Silakan hubungi kami untuk informasi lebih lanjut atau cek program lainnya.
                                    </div>
                                </div>
                            @endif

                            <!-- <div class="text-bg-primary-2 p-2"></div> -->
                            <form action="{{ route('pesan.program.store') }}" method="POST" @if($programClosed ?? false) style="pointer-events: none; opacity: 0.5;" @endif>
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
                                            <option value="" disabled selected>Pilih jadwal</option>

                                            @foreach($schedules as $schedule)
                                                @php
                                                    $isExpired = $schedule->end_time && Carbon::parse($schedule->end_time)->lt($now);
                                                @endphp

                                                <option
                                                    value="{{ $schedule->id }}"
                                                    {{ $isExpired ? 'disabled' : '' }}
                                                >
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
                                            <input type="email" name="email" class="form-control" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Nama Lengkap *</label>
                                            <input type="text" name="nama" class="form-control" required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Tempat Lahir *</label>
                                            <input type="text" name="tempat_lahir" class="form-control">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Tanggal Lahir *</label>
                                            <input type="date" name="tgl_lahir" class="form-control">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Jenis Kelamin *</label>
                                            <div class="d-flex gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="L">
                                                    <label class="form-check-label">Laki-laki</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="jenis_kelamin" value="P">
                                                    <label class="form-check-label">Perempuan</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Alamat KTP *</label>
                                            <textarea name="alamat_ktp" class="form-control" required></textarea>
                                            <div id="alamatKTPhelp" class="form-text">Di isi dengan alamat lengkap, sesuai alamat
                                            yang tertera di KTP
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Alamat Sekarang *</label>
                                            <textarea name="alamat_domisili" class="form-control" required></textarea>
                                            <div id="alamatDomisiliHelp" class="form-text">Di isi dengan alamat lengkap, sesuai alamat
                                                tempat tinggal sekarang</div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label class="form-label">Nomor Telepon *</label>
                                            <input type="text" name="no_hp" class="form-control" required>
                                            <div id="noHpHelp" class="form-text">Di isi dengan nomor telepon yang aktif.
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Pendidikan Terakhir *</label>
                                            <select class="form-select" name="pendidikan" required>
                                                <option value="" disabled selected>Pilih...</option>
                                                <option value="SMP">SMP</option>
                                                <option value="SMA">SMA</option>
                                                <option value="SMK">SMK</option>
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
                                            <input type="text" name="nama_sekolah" class="form-control" required>
                                            <div id="sekolahHelp" class="form-text">Di isi dengan prosesi / jabatan yang
                                                sekarang.
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Profesi / Jabatan *</label>
                                            <input type="text" name="profesi" class="form-control" required>
                                            <div id="profesiHelp" class="form-text">Di isi dengan prosesi / jabatan yang
                                                sekarang.
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Perusahaan / Organisasi *</label>
                                            <input type="text" name="instansi" class="form-control" required>
                                            <div id="instansiHelp" class="form-text">Di isi dengan nama perusahaan sekarang
                                                bekerja.</div>
                                        </div>
                                        
                                    </div>
                                </div>
                                
                                <div class="card-body p-4 border-bottom">
                                    <h5 class="mb-3">🎁 Kode Referral (Opsional)</h5>
                                    <div class="row g-3">
                                        <div class="col-md-8">
                                            <input type="text" id="referral_code_input" class="form-control text-uppercase" 
                                                placeholder="Masukkan kode referral jika ada">
                                            <input type="hidden" name="referral_code_id" id="referral_code_id" value="">
                                            <input type="hidden" name="discount_amount" id="discount_amount" value="0">
                                            <input type="hidden" name="cashback_amount" id="cashback_amount" value="0">
                                        </div>
                                        <div class="col-md-4">
                                            <button type="button" id="btn_validate_referral" class="btn btn-outline-primary w-100">
                                                <i class="bi bi-check-circle"></i> Validasi
                                            </button>
                                        </div>
                                    </div>
                                    <div id="referral_result" class="mt-3" style="display:none;"></div>
                                </div>

                                <div class="card-body p-4 border-bottom">
                                    <div class="mb-4 payment text-bg-primary-2 p-4 rounded">
                                        <label for="" class="form-label fs-5">Metode Pembayaran *</label>
                                        
                                        {{-- Display price with discount --}}
                                        <div id="price_display" class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center text-white">
                                                <span>Harga Program:</span>
                                                <span id="original_price">Rp {{ number_format($program->harga, 0, ',', '.') }}</span>
                                            </div>
                                            <div id="discount_row" style="display:none;" class="d-flex justify-content-between align-items-center text-warning">
                                                <span>Potongan:</span>
                                                <span id="discount_display">- Rp 0</span>
                                            </div>
                                            <div id="cashback_row" style="display:none;" class="d-flex justify-content-between align-items-center text-info">
                                                <span>Cashback (setelah bayar):</span>
                                                <span id="cashback_display">Rp 0</span>
                                            </div>
                                            <hr class="bg-white my-2">
                                            <div class="d-flex justify-content-between align-items-center text-white fw-bold">
                                                <span>Total Bayar:</span>
                                                <span id="final_price">Rp {{ number_format($program->harga, 0, ',', '.') }}</span>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-3 mb-2">
                                            <input type="radio" class="btn-check" id="success-outlined"
                                                autocomplete="off" checked name="harga" value="FULL">
                                            <label class="btn btn-outline-light" for="success-outlined">Full payment Rp
                                                {{ number_format($program->harga, 0, ',', '.') }}</label>

                                            <input type="radio" class="btn-check" id="danger-outlined"
                                                autocomplete="off" name="harga" value="DP">
                                            <label class="btn btn-outline-light" for="danger-outlined">DP Down payment Rp
                                                {{ number_format($program->harga_dp, 0, ',', '.') }}</label>
                                        </div>
                                    </div>
                                    <div class="mb-4 form-check">
                                        <input type="checkbox" class="form-check-input" id="persetujuan"
                                            onchange="toggleSubmitButton()" autocomplete="off">
                                        <label class="form-check-label" for="persetujuan"><u>Saya menyetujui
                                                keikutsertaan
                                                saya dalam program ini</u>. Saya memahami dan menyetujui bahwa informasi
                                            yang
                                            saya
                                            berikan akan dijaga kerahasiaannya</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary-2 px-3" id="submitBtn"
                                        disabled>Kirim</button>
                                    <button type="cancel" class="btn btn-outline-secondary">Cancel</button>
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
        const originalPrice = {{ $program->harga }};
        const dpPrice = {{ $program->harga_dp }};

        function toggleSubmitButton() {
            let checkBox = document.getElementById("persetujuan");
            let submitButton = document.getElementById("submitBtn");
            submitButton.disabled = !checkBox.checked;
        }

        function formatRupiah(number) {
            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function resetReferral() {
            document.getElementById('referral_code_id').value = '';
            document.getElementById('discount_amount').value = '0';
            document.getElementById('cashback_amount').value = '0';
            document.getElementById('discount_row').style.display = 'none';
            document.getElementById('cashback_row').style.display = 'none';
            document.getElementById('final_price').textContent = formatRupiah(originalPrice);
            document.getElementById('referral_result').style.display = 'none';
        }

        document.getElementById('btn_validate_referral').addEventListener('click', async function() {
            const code = document.getElementById('referral_code_input').value.trim();
            const resultDiv = document.getElementById('referral_result');

            // Check if DP is selected - referral not allowed
            const paymentMethod = document.querySelector('input[name="harga"]:checked').value;
            if (paymentMethod === 'DP') {
                resultDiv.innerHTML = '<div class="alert alert-warning mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Kode referral hanya berlaku untuk pembayaran <strong>Full Payment</strong></div>';
                resultDiv.style.display = 'block';
                resetReferral();
                return;
            }

            if (!code) {
                resetReferral();
                return;
            }

            try {
                const response = await fetch('{{ route("api.validate.referral") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ code: code, price: originalPrice })
                });

                const data = await response.json();

                if (data.valid) {
                    // Set hidden inputs
                    document.getElementById('referral_code_id').value = data.referral.id;
                    document.getElementById('discount_amount').value = data.discount_amount;
                    document.getElementById('cashback_amount').value = data.cashback_amount;

                    // Show success message
                    resultDiv.innerHTML = '<div class="alert alert-success mb-0"><i class="bi bi-check-circle-fill"></i> ' + data.message + '</div>';
                    resultDiv.style.display = 'block';

                    // Update price display
                    if (data.referral.type === 'discount') {
                        document.getElementById('discount_row').style.display = 'flex';
                        document.getElementById('discount_display').textContent = '- ' + formatRupiah(data.discount_amount);
                        document.getElementById('cashback_row').style.display = 'none';
                    } else {
                        document.getElementById('cashback_row').style.display = 'flex';
                        document.getElementById('cashback_display').textContent = formatRupiah(data.cashback_amount);
                        document.getElementById('discount_row').style.display = 'none';
                    }
                    
                    document.getElementById('final_price').textContent = formatRupiah(data.final_price);
                } else {
                    resetReferral();
                    resultDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="bi bi-x-circle-fill"></i> ' + data.message + '</div>';
                    resultDiv.style.display = 'block';
                }
            } catch (error) {
                resetReferral();
                resultDiv.innerHTML = '<div class="alert alert-danger mb-0"><i class="bi bi-x-circle-fill"></i> Kode referral tidak valid</div>';
                resultDiv.style.display = 'block';
            }
        });

        // Handle payment method change - reset referral when DP is selected
        document.querySelectorAll('input[name="harga"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                const resultDiv = document.getElementById('referral_result');
                const referralInput = document.getElementById('referral_code_input');
                const validateBtn = document.getElementById('btn_validate_referral');
                
                if (this.value === 'DP') {
                    // Reset referral when switching to DP
                    resetReferral();
                    referralInput.disabled = true;
                    referralInput.placeholder = 'Kode referral tidak berlaku untuk DP';
                    validateBtn.disabled = true;
                    resultDiv.innerHTML = '<div class="alert alert-warning mb-0"><i class="bi bi-info-circle-fill"></i> Kode referral hanya berlaku untuk <strong>Full Payment</strong></div>';
                    resultDiv.style.display = 'block';
                } else {
                    // Enable referral for Full Payment
                    referralInput.disabled = false;
                    referralInput.placeholder = 'Masukkan kode referral jika ada';
                    validateBtn.disabled = false;
                    resultDiv.style.display = 'none';
                }
            });
        });
    </script>
@endsection
