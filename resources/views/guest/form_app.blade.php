@extends('layouts.admin.main')
@section('style')
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <style>
        .signature-pad {
            border: 2px solid #ddd;
            border-radius: 4px;
            cursor: crosshair;
            background: white;
            display: block;
            width: 100% !important;
            height: 300px !important;
            margin-bottom: 10px;
        }
        .signature-actions {
            margin-top: 10px;
        }
        .signature-actions button {
            margin-right: 5px;
        }
    </style>
@endsection
@section('content')
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-12 order-md-1 order-last">
                    <h3>Form Application 01 <br>Permohonan Sertifikasi Kompetensi</h3>
                    <p class="text-subtitle text-muted">Rincian Data Pemohon Sertifikasi
                        Pada bagian ini, cantumkan data pribadi, data pendidikan formal serta data pekerjaan anda pada saat
                        ini.
                    </p>
                </div>
            </div>
        </div>
        <section class="section">
            @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            {{-- <form action="{{ route('form.app.store') }}" method="POST"> --}}
            <form id="applicationForm" action="{{ route('form.app.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Program/Schema Selection -->
                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="schema_id"><strong>Pilih Program Sertifikasi</strong></label>
                                            <select id="schema_id" name="schema_id" class="form-control" required>
                                                <option value="">-- Pilih Program --</option>
                                                @foreach ($schemas as $schema)
                                                    <option value="{{ $schema->id }}">
                                                        {{ $schema->nomor }} - {{ $schema->judul }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Pilih program sertifikasi yang ingin Anda ikuti</small>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="tujuan_assessment"><strong>Tujuan Assessment</strong> <span class="text-danger">*</span></label>
                                            <select id="tujuan_assessment" name="tujuan_assessment" class="form-control" required>
                                                <option value="">-- Pilih Tujuan --</option>
                                                <option value="Sertifikasi">Sertifikasi</option>
                                                <option value="Sertifiksasi Ulang">Sertifiksasi Ulang</option>
                                                <option value="Pengakuan Kompetensi Terkini (PKT)">Pengakuan Kompetensi Terkini (PKT)</option>
                                                <option value="Rekognisi Pembelajaran Lampau">Rekognisi Pembelajaran Lampau</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                            <small class="form-text text-muted">Pilih tujuan sertifikasi sesuai dengan pengalaman yang anda miliki</small>
                                        </div>
                                    </div>
                                </div>
                                <hr>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-12 mt-5 mb-2">
                                            <h6>Data Diri</h6>
                                            <hr>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-7">
                                                <div class="form-group">
                                                    <label for="">Nama</label>
                                                    <input type="text" id="" name="nama" class="form-control"
                                                        placeholder="ex : M.Sutarno">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="">Email</label>
                                                    <input type="text" id="email" class="form-control" disabled
                                                        value="{{ Auth::user()->email }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Nomor KTP/Paspor/NIK</label>
                                                    <input type="text" name="nik" id="" class="form-control"
                                                        placeholder="0340217xxxxxxxx">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Tempat Lahir</label>
                                                    <input type="text" name="tempat_lahir" id=""
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Tanggal Lahir</label>
                                                    <input type="date" name="tanggal_lahir" id=""
                                                        class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Jenis Kelamin</label>
                                                    {{ html()->select('jenis_kelamin', ['L' => 'Laki-laki', 'P' => 'Perempuan'])->id('jenis_kelamin')->class('form-control') }}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Warga Negara</label>
                                                    {{ html()->select('warga_negara', ['WNI' => 'Warga Negara Indonesia', 'WNA' => 'Warga Negara Asing'])->id('warga_negara')->class('form-control') }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-5 mb-2">
                                            <h6>Kualifikasi Pendidikan</h6>
                                            <hr>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Jenjang Pendidikan</label>
                                                    {{ html()->select('pendidikan', [
                                                            'S3' => 'Strata 3',
                                                            'S2' => 'Strata 2',
                                                            'S1' => 'Strata 1',
                                                            'D4' => 'Diploma 4',
                                                            'D3' => 'Diploma 3',
                                                            'D2' => 'Diploma 2',
                                                            'D1' => 'Diploma 1',
                                                            'SMA' => 'Sekolah Menegah Atas',
                                                            'SMK' => 'Sekolah Menegah Kejuruan',
                                                            'SMP' => 'Sekolah Menegah Pertama',
                                                            'SD' => 'Sekolah Dasar',
                                                        ])->id('pendidikan')->class('form-control') }}
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="">Nama Sekolah/Kampus</label>
                                                    <input type="text" name="nama_sekolah" id=""
                                                        class="form-control" placeholder="Universitas Indonesia">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-5 mb-2">
                                            <h6>Alamat Lengkap</h6>
                                            <hr>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="">Nomor Telepon</label>
                                                    <input type="text" name="telepon" id="" class="form-control"
                                                        placeholder="082313123123">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Kode Pos</label>
                                                    <input type="text" name="kode_pos" id=""
                                                        class="form-control" placeholder="55744">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Alamat</label>
                                            <input type="text" name="alamat" id="" class="form-control"
                                                placeholder="Jl. Jend. Gatot Subroto no.1 RT 001/RW 001">
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="">Provinsi</label>
                                                {{ html()->select('provinsi', $provinces)->id('provinces')->class('form-control choices') }}
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Kabupaten</label>
                                                <select class="form-control" id="regencies" name="kabupaten">

                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="">Kecamatan</label>
                                                <select class="form-control" id="districs" name="kecamatan">
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="">Kalurahan</label>
                                                <select class="form-control" id="villages" name="kalurahan">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mt-5 mb-2">
                                            <h6>Data Pekerjaan</h6>
                                            <hr>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Nama Institusi / Perusahaan</label>
                                                    <input type="text" name="nama_institusi" id=""
                                                        class="form-control" placeholder="PT Maju Indonesia">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="">Jabatan</label>
                                                    <input type="text" name="jabatan" id=""
                                                        class="form-control" placeholder="">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="">Alamat Kantor</label>
                                                    <input type="text" name="alamat_kantor" id=""
                                                        class="form-control" placeholder="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Kode Pos</label>
                                                    <input type="text" name="kode_pos_kantor" id=""
                                                        class="form-control" placeholder="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Nomor Telepon</label>
                                                    <input type="text" name="tlp_kantor" id=""
                                                        class="form-control" placeholder="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Email</label>
                                                    <input type="text" name="email_kantor" id=""
                                                        class="form-control" placeholder="">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="">Fax</label>
                                                    <input type="text" name="fax_kantor" id=""
                                                        class="form-control" placeholder="">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Signature Pad Section -->
                                    <div class="col-md-12 mt-5 mb-2">
                                        <h6>Tanda Tangan Digital</h6>
                                        <hr>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="signature"><strong>Tanda Tangan</strong> <span class="text-danger">*</span></label>
                                            <p class="text-muted small">Tanda tangani menggunakan mouse atau touchpad</p>
                                            <canvas id="signaturePad" class="signature-pad"></canvas>
                                            <input type="hidden" id="signature" name="signature" value="">
                                            <div class="signature-actions">
                                                <button type="button" class="btn btn-sm btn-outline-danger" id="clearSignature">
                                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Bersihkan
                                                </button>
                                                <small class="text-muted ms-2" id="signatureStatus">Belum ada tanda tangan</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('apl-01.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                                            <input type="submit" class="btn btn-primary" value="Simpan">
                                            {{-- <a href="{{ route('bukti.persyaratan') }}" class="btn btn-outline-primary">Next</a> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-md-4">
    <div class="card">
        <div class="card-body">
            <div class="row">
            </div>
        </div>
    </div>
</div> --}}
                </div>
            </form>
        </section>
    @endsection
    @section('script')
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
        <script>
            // let choices = document.querySelectorAll(".choices");
            // let initChoice
            // for (let i = 0; i < choices.length; i++) {
            // if (choices[i].classList.contains("multiple-remove")) {
            //     initChoice = new Choices(choices[i], {
            //     delimiter: ",",
            //     editItems: true,
            //     maxItemCount: -1,
            //     removeItemButton: true,
            //     allowHTML: true
            //     })
            // } else {
            //     initChoice = new Choices(choices[i],{
            //         allowHTML: true,
            //     })
            // }
            // }

            $('#provinces').on('change', function() {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('get_regencies') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id_province: $(this).val()
                    },
                    success: function(response) {

                        $('#regencies').empty();

                        $.each(response, function(key, value) {
                            $('#regencies').append($("<option></option>").attr("value", key).text(
                                value));
                        });

                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });

            $('#regencies').on('change', function() {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('get_districts') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id_regency: $(this).val()
                    },
                    success: function(response) {
                        $('#districs').empty();
                        $.each(response, function(key, value) {
                            $('#districs').append($("<option></option>").attr("value", key).text(
                                value));
                        });
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });

            $('#districs').on('change', function() {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('get_villages') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id_district: $(this).val()
                    },
                    success: function(response) {
                        $('#villages').empty();
                        $.each(response, function(key, value) {
                            $('#villages').append($("<option></option>").attr("value", key).text(
                                value));
                        });
                    },
                    error: function(error) {
                        console.log(error);
                    }
                });
            });
        </script>
        
        <!-- Signature Pad Library -->
        <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
        <script>
            let signaturePad;

            function initSignaturePad() {
                const canvas = document.getElementById('signaturePad');
                const signatureInput = document.getElementById('signature');
                const clearBtn = document.getElementById('clearSignature');
                const statusText = document.getElementById('signatureStatus');

                if (!canvas) return;

                // Set canvas resolution properly
                const ratio = Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = 300 * ratio;
                canvas.getContext("2d").scale(ratio, ratio);

                // Initialize signature pad
                signaturePad = new SignaturePad(canvas, {
                    backgroundColor: 'rgb(255, 255, 255)',
                    penColor: 'rgb(0, 0, 0)',
                    minWidth: 1,
                    maxWidth: 3,
                    throttle: 16,
                    minDistance: 5,
                    velocityFilterWeight: 0.7,
                    onBegin: function() {
                        console.log('Drawing started');
                    },
                    onEnd: function() {
                        console.log('Drawing ended');
                        updateSignatureStatus();
                    }
                });

                function updateSignatureStatus() {
                    if (signaturePad && !signaturePad.isEmpty()) {
                        const signatureData = signaturePad.toDataURL('image/png');
                        signatureInput.value = signatureData;
                        statusText.textContent = 'Tanda tangan sudah diambil ✓';
                        statusText.classList.remove('text-muted');
                        statusText.classList.add('text-success');
                        console.log('Signature saved, length:', signatureData.length);
                    }
                }

                // Clear button handler
                clearBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    signaturePad.clear();
                    signatureInput.value = '';
                    statusText.textContent = 'Belum ada tanda tangan';
                    statusText.classList.remove('text-success');
                    statusText.classList.add('text-muted');
                    console.log('Signature cleared');
                });

                // Listen for changes
                canvas.addEventListener('mouseup', updateSignatureStatus);
                canvas.addEventListener('touchend', updateSignatureStatus);
            }

            // Initialize when document is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSignaturePad);
            } else {
                initSignaturePad();
            }

            // Validate signature before form submit
            // document.addEventListener('submit', function(e) {
            //     if (e.target.tagName === 'FORM') {
            //         const signatureInput = document.getElementById('signature');
            //         if (!signatureInput.value || signatureInput.value.trim() === '') {
            //             e.preventDefault();
            //             alert('Mohon tanda tangani di area tanda tangan sebelum menyimpan');
            //             return false;
            //         }
            //     }
            // }, true);

            // coba start
            // document.querySelector('form').addEventListener('submit', function (e) {
            document.getElementById('applicationForm').addEventListener('submit', function (e) {
                if (!signaturePad || signaturePad.isEmpty()) {
                    e.preventDefault();
                    alert('Mohon tanda tangani di area tanda tangan sebelum menyimpan');
                    return false;
                }

                // PAKSA simpan signature saat submit
                const signatureData = signaturePad.toDataURL('image/png');
                document.getElementById('signature').value = signatureData;
            });
            // coba end
        </script>
        {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}
        {{-- <script>
    $(document).ready(function() {
        $('#provinces').select2();
    });
</script> --}}
    @endsection
