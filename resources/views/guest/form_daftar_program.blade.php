@extends('layouts.front.main')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <!-- <h1 class="mb-2 mb-lg-0">Starter Page</h1> -->
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Formulir</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section ">
            <div class="container-fluid">
                <div class="row px-4">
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

                                <div class="mb-3">
                                    <label for="schedule" class="form-label">Pilih Jadwal *</label>
                                    <select name="program_schedule_id" id="schedule" class="form-select" required @if($programClosed ?? false) disabled @endif>
                                        <option value="" disabled {{ request('schedule_id') ? '' : 'selected' }}>Pilih jadwal</option>
                                        @foreach(($schedules ?? []) as $schedule)
                                            <option value="{{ $schedule->id }}" {{ request('schedule_id') == $schedule->id ? 'selected' : '' }}>
                                                {{ optional($schedule->start_time)->format('d M Y H:i') }} - {{ optional($schedule->end_time)->format('d M Y H:i') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if(empty($schedules) || count($schedules) === 0)
                                        <div class="form-text text-danger">Belum ada jadwal aktif untuk program ini.</div>
                                    @endif
                                </div>
                                <div class="card-body p-4">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Alamat email *</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            aria-describedby="emailHelp">
                                        <div id="emailHelp" class="form-text">Di isi dengan alamat email yang aktif.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama lengkap *</label>
                                        <input type="text" class="form-control" id="nama" name="nama"
                                            aria-describedby="emailHelp">
                                        <div id="emailHelp" class="form-text">Di isi dengan nama lengkap sesuai KTP jika ada
                                            gelar boleh di cantumkan.</div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="tempat_lahir" class="form-label">Tempat lahir *</label>
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                            aria-describedby="emailHelp">
                                        <div id="emailHelp" class="form-text">Di isi dengan tempat lahir sesuai KTP.</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tgl_lahir" class="form-label">Tanggal lahir *</label>
                                        <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir"
                                            aria-describedby="emailHelp">
                                        <div id="emailHelp" class="form-text">Di isi dengan tanggal lahir sesuai KTP.</div>
                                    </div>
                                    <div class="mb-3 gender">
                                        <label for="" class="form-label">Jenis kelamin *</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                id="jenisKelamin1" value="L">
                                            <label class="form-check-label" for="jenisKelamin1">
                                                Laki-laki
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin"
                                                id="jenisKelamin2" value="P">
                                            <label class="form-check-label" for="jenisKelamin2">
                                                Perempuan
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Alamat KTP *</label>
                                        <textarea name="alamat_ktp" class="form-control" id=""></textarea>
                                        <div id="emailHelp" class="form-text">Di isi dengan alamat lengkap, sesuai alamat
                                            yang tertera di KTP
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Alamat Sekarang *</label>
                                        <textarea name="alamat_domisili" class="form-control" id=""></textarea>
                                        <div id="emailHelp" class="form-text">Di isi dengan alamat lengkap, sesuai alamat
                                            tempat tinggal
                                            sekarang</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="no_hp" class="form-label">Nomor telepon *</label>
                                        <input type="text" class="form-control" id="no_hp" name="no_hp"
                                            aria-describedby="emailHelp">
                                        <div id="emailHelp" class="form-text">Di isi dengan nomor telepon yang aktif.
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Pendidikan terakhir *</label>
                                        <select class="form-select" aria-label="Default select example"
                                            name="pendidikan">
                                            <option selected>Pilih...</option>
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
                                    <div class="mb-3">
                                        <label for="sekolah" class="form-label">Sekolah / Universitas *</label>
                                        <input type="text" class="form-control" id="sekolah" name="nama_sekolah">
                                        <div id="emailHelp" class="form-text">Di isi dengan prosesi / jabatan yang
                                            sekarang.
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="profesi" class="form-label">Profesi / Jabatan *</label>
                                        <input type="text" class="form-control" id="profesi" name="profesi">
                                        <div id="emailHelp" class="form-text">Di isi dengan prosesi / jabatan yang
                                            sekarang.
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="instansi" class="form-label">Perusahaan / Organisasi *</label>
                                        <input type="text" class="form-control" id="instansi" name="instansi">
                                        <div id="emailHelp" class="form-text">Di isi dengan nama perusahaan sekarang
                                            bekerja.</div>
                                    </div>
                                    <div class="mb-4 payment text-bg-primary-2 p-4 rounded">
                                        <label for="" class="form-label fs-5">Metode Pembayaran *</label>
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
                                    <button type="cancel" class="btn btn-secondary">Cancel</button>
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
        function toggleSubmitButton() {
            let checkBox = document.getElementById("persetujuan");
            let submitButton = document.getElementById("submitBtn");

            // Jika checkbox dicentang, tombol aktif; jika tidak, tombol tetap disabled
            submitButton.disabled = !checkBox.checked;
        }
    </script>
@endsection
