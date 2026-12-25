@extends('layouts.admin.main')
@section('content')

<style>
    .section-divider {
        border-top: 2px solid #435ebe;
        margin: 2rem 0 1.5rem 0;
        padding-top: 1.5rem;
    }
    
    .section-title {
        color: #435ebe;
        font-weight: 600;
        margin-bottom: 1rem;
    }
</style>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tambah Data APL Manual</h3>
                <p class="text-subtitle text-muted">Input data peserta APL secara manual oleh admin</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('data-sertifikasi.index') }}">Data Sertifikasi</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Manual</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <form id="form-apl-manual" action="{{ route('apl.manual.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- User Account Section -->
                    <div class="section-title">
                        <i class="bi bi-person-circle me-2"></i>Akun Login Peserta
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="name" class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Personal Data Section -->
                    <div class="section-divider"></div>
                    <div class="section-title">
                        <i class="bi bi-person-badge me-2"></i>Data Pribadi
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" name="nama" value="{{ old('nama') }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nik" class="form-label">NIK <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nik') is-invalid @enderror" 
                                       id="nik" name="nik" value="{{ old('nik') }}" required>
                                @error('nik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                        id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" 
                                       id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required>
                                @error('tempat_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                       id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                                @error('tanggal_lahir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                          id="alamat" name="alamat" rows="2" required>{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="provinsi" class="form-label">Provinsi <span class="text-danger">*</span></label>
                                <select class="form-select @error('provinsi') is-invalid @enderror" 
                                        id="provinsi" name="provinsi" required>
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $id => $name)
                                        <option value="{{ $id }}" {{ old('provinsi') == $id ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                                @error('provinsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="kabupaten" class="form-label">Kabupaten <span class="text-danger">*</span></label>
                                <select class="form-select @error('kabupaten') is-invalid @enderror" 
                                        id="kabupaten" name="kabupaten" required>
                                    <option value="">Pilih Kabupaten</option>
                                </select>
                                @error('kabupaten')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="kecamatan" class="form-label">Kecamatan <span class="text-danger">*</span></label>
                                <select class="form-select @error('kecamatan') is-invalid @enderror" 
                                        id="kecamatan" name="kecamatan" required>
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                                @error('kecamatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="kalurahan" class="form-label">Kelurahan <span class="text-danger">*</span></label>
                                <select class="form-select @error('kalurahan') is-invalid @enderror" 
                                        id="kalurahan" name="kalurahan" required>
                                    <option value="">Pilih Kelurahan</option>
                                </select>
                                @error('kalurahan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="kode_pos" class="form-label">Kode Pos <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('kode_pos') is-invalid @enderror" 
                                       id="kode_pos" name="kode_pos" value="{{ old('kode_pos') }}" required>
                                @error('kode_pos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="telepon" class="form-label">Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('telepon') is-invalid @enderror" 
                                       id="telepon" name="telepon" value="{{ old('telepon') }}" required>
                                @error('telepon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="warga_negara" class="form-label">Kewarganegaraan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('warga_negara') is-invalid @enderror" 
                                       id="warga_negara" name="warga_negara" value="{{ old('warga_negara', 'Indonesia') }}" required>
                                @error('warga_negara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pendidikan" class="form-label">Pendidikan Terakhir <span class="text-danger">*</span></label>
                                <select class="form-select @error('pendidikan') is-invalid @enderror" 
                                        id="pendidikan" name="pendidikan" required>
                                    <option value="">Pilih Pendidikan</option>
                                    <option value="SD" {{ old('pendidikan') == 'SD' ? 'selected' : '' }}>SD</option>
                                    <option value="SMP" {{ old('pendidikan') == 'SMP' ? 'selected' : '' }}>SMP</option>
                                    <option value="SMA/SMK" {{ old('pendidikan') == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                                    <option value="D3" {{ old('pendidikan') == 'D3' ? 'selected' : '' }}>D3</option>
                                    <option value="S1" {{ old('pendidikan') == 'S1' ? 'selected' : '' }}>S1</option>
                                    <option value="S2" {{ old('pendidikan') == 'S2' ? 'selected' : '' }}>S2</option>
                                    <option value="S3" {{ old('pendidikan') == 'S3' ? 'selected' : '' }}>S3</option>
                                </select>
                                @error('pendidikan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_sekolah" class="form-label">Nama Sekolah/Institusi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_sekolah') is-invalid @enderror" 
                                       id="nama_sekolah" name="nama_sekolah" value="{{ old('nama_sekolah') }}" required>
                                @error('nama_sekolah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Work Data Section -->
                    <div class="section-divider"></div>
                    <div class="section-title">
                        <i class="bi bi-briefcase me-2"></i>Data Pekerjaan (Opsional)
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nama_institusi" class="form-label">Nama Institusi/Perusahaan</label>
                                <input type="text" class="form-control @error('nama_institusi') is-invalid @enderror" 
                                       id="nama_institusi" name="nama_institusi" value="{{ old('nama_institusi') }}">
                                @error('nama_institusi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control @error('jabatan') is-invalid @enderror" 
                                       id="jabatan" name="jabatan" value="{{ old('jabatan') }}">
                                @error('jabatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="alamat_kantor" class="form-label">Alamat Kantor</label>
                                <textarea class="form-control @error('alamat_kantor') is-invalid @enderror" 
                                          id="alamat_kantor" name="alamat_kantor" rows="2">{{ old('alamat_kantor') }}</textarea>
                                @error('alamat_kantor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tlp_kantor" class="form-label">Telepon Kantor</label>
                                <input type="text" class="form-control @error('tlp_kantor') is-invalid @enderror" 
                                       id="tlp_kantor" name="tlp_kantor" value="{{ old('tlp_kantor') }}">
                                @error('tlp_kantor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="fax_kantor" class="form-label">Fax Kantor</label>
                                <input type="text" class="form-control @error('fax_kantor') is-invalid @enderror" 
                                       id="fax_kantor" name="fax_kantor" value="{{ old('fax_kantor') }}">
                                @error('fax_kantor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="email_kantor" class="form-label">Email Kantor</label>
                                <input type="email" class="form-control @error('email_kantor') is-invalid @enderror" 
                                       id="email_kantor" name="email_kantor" value="{{ old('email_kantor') }}">
                                @error('email_kantor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="kode_pos_kantor" class="form-label">Kode Pos Kantor</label>
                                <input type="text" class="form-control @error('kode_pos_kantor') is-invalid @enderror" 
                                       id="kode_pos_kantor" name="kode_pos_kantor" value="{{ old('kode_pos_kantor') }}">
                                @error('kode_pos_kantor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Documents Section -->
                    <div class="section-divider"></div>
                    <div class="section-title">
                        <i class="bi bi-file-earmark-text me-2"></i>Dokumen Persyaratan (Opsional)
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="ijazah" class="form-label">Ijazah (PDF/JPG/PNG, max {{ \App\Models\BuktiPersyaratan::MAKS_LABEL }})</label>
                                <input type="file" class="form-control @error('ijazah') is-invalid @enderror" 
                                       id="ijazah" name="ijazah" accept=".pdf,.jpg,.jpeg,.png"
                                       data-label="{{ \App\Models\BuktiPersyaratan::JENIS['ijazah'] }}">
                                @error('ijazah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sk_kerja" class="form-label">Surat Pengalaman Kerja (PDF/JPG/PNG, max {{ \App\Models\BuktiPersyaratan::MAKS_LABEL }})</label>
                                <input type="file" class="form-control @error('sk_kerja') is-invalid @enderror" 
                                       id="sk_kerja" name="sk_kerja" accept=".pdf,.jpg,.jpeg,.png"
                                       data-label="{{ \App\Models\BuktiPersyaratan::JENIS['sk_kerja'] }}">
                                @error('sk_kerja')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="ktp" class="form-label">KTP (PDF/JPG/PNG, max {{ \App\Models\BuktiPersyaratan::MAKS_LABEL }})</label>
                                <input type="file" class="form-control @error('ktp') is-invalid @enderror" 
                                       id="ktp" name="ktp" accept=".pdf,.jpg,.jpeg,.png"
                                       data-label="{{ \App\Models\BuktiPersyaratan::JENIS['ktp'] }}">
                                @error('ktp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="foto" class="form-label">Pas Foto 3x4 (PDF/JPG/PNG, max {{ \App\Models\BuktiPersyaratan::MAKS_LABEL }})</label>
                                <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                                       id="foto" name="foto" accept=".pdf,.jpg,.jpeg,.png"
                                       data-label="{{ \App\Models\BuktiPersyaratan::JENIS['foto'] }}">
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="cv" class="form-label">Curriculum Vitae (PDF/JPG/PNG, max {{ \App\Models\BuktiPersyaratan::MAKS_LABEL }})</label>
                                <input type="file" class="form-control @error('cv') is-invalid @enderror" 
                                       id="cv" name="cv" accept=".pdf,.jpg,.jpeg,.png"
                                       data-label="{{ \App\Models\BuktiPersyaratan::JENIS['cv'] }}">
                                @error('cv')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Certification Section -->
                    <div class="section-divider"></div>
                    <div class="section-title">
                        <i class="bi bi-award me-2"></i>Data Sertifikasi
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="schema_id" class="form-label">Skema Sertifikasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('schema_id') is-invalid @enderror" 
                                        id="schema_id" name="schema_id" required>
                                    <option value="">Pilih Skema Sertifikasi</option>
                                    @foreach($schemas as $schema)
                                        <option value="{{ $schema->id }}" {{ old('schema_id') == $schema->id ? 'selected' : '' }}>
                                            {{ $schema->nomor }} - {{ $schema->judul }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('schema_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tujuan" class="form-label">Tujuan Sertifikasi <span class="text-danger">*</span></label>
                                <select class="form-select @error('tujuan') is-invalid @enderror" 
                                        id="tujuan" name="tujuan" required>
                                    <option value="">Pilih Tujuan</option>
                                    <option value="Sertifikasi" {{ old('tujuan') == 'Sertifikasi' ? 'selected' : '' }}>Sertifikasi</option>
                                    <option value="Sertifikasi Ulang" {{ old('tujuan') == 'Sertifikasi Ulang' ? 'selected' : '' }}>Sertifikasi Ulang</option>
                                    <option value="Lainnya" {{ old('tujuan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('tujuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div id="pesan-berkas" class="alert alert-danger mt-3 mb-0" role="alert" hidden></div>

                    <!-- Submit Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="bi bi-save me-1"></i> Simpan Data APL
                            </button>
                            <a href="{{ route('data-sertifikasi.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Load Kabupaten when Provinsi changes
        $('#provinsi').on('change', function() {
            let provinsiId = $(this).val();
            $('#kabupaten').html('<option value="">Loading...</option>');
            $('#kecamatan').html('<option value="">Pilih Kecamatan</option>');
            $('#kalurahan').html('<option value="">Pilih Kelurahan</option>');
            
            if (provinsiId) {
                $.ajax({
                    url: '{{ route("get_regencies") }}',
                    type: 'POST',
                    data: {
                        province_id: provinsiId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $('#kabupaten').html('<option value="">Pilih Kabupaten</option>');
                        $.each(data, function(key, value) {
                            $('#kabupaten').append('<option value="' + key + '">' + value + '</option>');
                        });
                    }
                });
            }
        });

        // Load Kecamatan when Kabupaten changes
        $('#kabupaten').on('change', function() {
            let kabupatenId = $(this).val();
            $('#kecamatan').html('<option value="">Loading...</option>');
            $('#kalurahan').html('<option value="">Pilih Kelurahan</option>');
            
            if (kabupatenId) {
                $.ajax({
                    url: '{{ route("get_districts") }}',
                    type: 'POST',
                    data: {
                        regency_id: kabupatenId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $('#kecamatan').html('<option value="">Pilih Kecamatan</option>');
                        $.each(data, function(key, value) {
                            $('#kecamatan').append('<option value="' + key + '">' + value + '</option>');
                        });
                    }
                });
            }
        });

        // Load Kelurahan when Kecamatan changes
        $('#kecamatan').on('change', function() {
            let kecamatanId = $(this).val();
            $('#kalurahan').html('<option value="">Loading...</option>');
            
            if (kecamatanId) {
                $.ajax({
                    url: '{{ route("get_villages") }}',
                    type: 'POST',
                    data: {
                        district_id: kecamatanId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(data) {
                        $('#kalurahan').html('<option value="">Pilih Kelurahan</option>');
                        $.each(data, function(key, value) {
                            $('#kalurahan').append('<option value="' + key + '">' + value + '</option>');
                        });
                    }
                });
            }
        });
    });

    // Berkas yang terlalu besar ditahan di sini, supaya isian lain tidak hilang.
    (function () {
        var form = document.getElementById('form-apl-manual');
        var kotak = document.getElementById('pesan-berkas');
        var maksByte = {{ \App\Models\BuktiPersyaratan::MAKS_KB }} * 1024;
        var maksLabel = @json(\App\Models\BuktiPersyaratan::MAKS_LABEL);
        var batasKiriman = {{ (int) $batasKiriman }};

        function ukuran(byte) {
            return (Math.ceil(byte / 1048576 * 10) / 10).toFixed(1).replace('.', ',') + ' MB';
        }

        form.addEventListener('submit', function (e) {
            var pesan = [];
            var total = 0;

            Array.prototype.forEach.call(form.querySelectorAll('input[type="file"]'), function (input) {
                var berkas = input.files && input.files[0];
                if (!berkas) {
                    return;
                }
                total += berkas.size;
                if (berkas.size > maksByte) {
                    pesan.push(input.getAttribute('data-label') + ' belum tersimpan: ukuran berkas '
                        + ukuran(berkas.size) + ', maksimal ' + maksLabel + '.');
                }
            });

            if (!pesan.length && batasKiriman && total > batasKiriman) {
                pesan.push('Total ukuran berkas ' + ukuran(total)
                    + ' melebihi batas kiriman server. Perkecil berkas, lalu simpan lagi.');
            }

            kotak.textContent = pesan.join(' ');
            kotak.hidden = !pesan.length;
            if (pesan.length) {
                e.preventDefault();
                kotak.scrollIntoView({ block: 'center' });
            }
        });
    })();
</script>
@endpush

@endsection
