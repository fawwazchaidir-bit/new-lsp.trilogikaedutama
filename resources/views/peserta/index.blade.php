@extends('layouts.admin.main')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                     <h3>Manajemen Data Peserta</h3>
                    <hr style="border: 2px solid #94bde9;">
                    <a href="{{ route('peserta.create') }}" class="btn btn-primary mb-3">
                        <i class="bi bi-plus-circle"></i> Tambah Peserta
                    </a>
                    {{-- <h4>Manajemen Data Peserta</h4> --}}
                </div>
                <div class="card-body">
                    {{-- Success Message --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Tombol Tambah --}}
                    

                    {{-- Tabel Simple --}}
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>NIK</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pesertas as $index => $peserta)
                                    <tr>
                                        <td>{{ $pesertas->firstItem() + $index }}</td>
                                        <td>{{ $peserta->nama }}</td>
                                        <td>{{ $peserta->nik ?? '-' }}</td>
                                        <td>{{ $peserta->email ?? '-' }}</td>
                                        <td>{{ $peserta->telepon ?? '-' }}</td>
                                        <td>
                                            @if ($peserta->jenis_kelamin == 'L')
                                                Laki-laki
                                            @elseif($peserta->jenis_kelamin == 'P')
                                                Perempuan
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('peserta.edit', $peserta->id) }}"
                                               class="btn btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('peserta.destroy', $peserta->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                            <button type="button" 
                                               class="btn btn-info btn-submit-sertif ms-1"
                                               data-id="{{ $peserta->id }}" 
                                               data-nama="{{ $peserta->nama }}"
                                               title="Pengajuan Sertifikat">
                                                <i class="bi bi-file-earmark-plus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada data peserta</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Laravel Pagination --}}
                    <div class="mt-3">
                        {{ $pesertas->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('meta')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('style')
    <link rel="stylesheet" href="{{ asset('mazer') }}/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('mazer') }}/assets/compiled/css/table-datatable-jquery.css">
    <style>
        body.theme-dark p {
            margin-bottom: 0rem;
            margin-top: 0;
        }
    </style>
@endsection


    <!-- Modal Tambah -->
    <div class="modal fade text-left" id="modal-tambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success">
                    <h4 class="modal-title text-white" id="modalTambahLabel">Tambah Data Peserta</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="{{ route('peserta.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" id="nama" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nik" class="form-label">NIK</label>
                                    <input type="text" name="nik" id="nik" class="form-control" maxlength="16">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" id="email" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="telepon" class="form-label">Telepon</label>
                                    <input type="text" name="telepon" id="telepon" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                                        <option value="">Pilih</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="warga_negara" class="form-label">Warga Negara</label>
                                    <input type="text" name="warga_negara" id="warga_negara" class="form-control" value="Indonesia">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
                                    <select name="pendidikan" id="pendidikan" class="form-control">
                                        <option value="">Pilih</option>
                                        <option value="SD">SD</option>
                                        <option value="SMP">SMP</option>
                                        <option value="SMA/SMK">SMA/SMK</option>
                                        <option value="D3">D3</option>
                                        <option value="S1">S1</option>
                                        <option value="S2">S2</option>
                                        <option value="S3">S3</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" id="alamat" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode_pos" class="form-label">Kode Pos</label>
                                    <input type="text" name="kode_pos" id="kode_pos" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama_sekolah" class="form-label">Nama Sekolah/Instansi</label>
                                    <input type="text" name="nama_sekolah" id="nama_sekolah" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Batal</span>
                        </button>
                        <button type="submit" class="btn btn-success ms-1">
                            <i class="bx bx-check d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade text-left" id="modal-edit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h4 class="modal-title text-white" id="modalEditLabel">Edit Data Peserta</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form action="" method="POST" id="formEdit">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_nik" class="form-label">NIK</label>
                                    <input type="text" name="nik" id="edit_nik" class="form-control" maxlength="16">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_email" class="form-label">Email</label>
                                    <input type="email" name="email" id="edit_email" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_telepon" class="form-label">Telepon</label>
                                    <input type="text" name="telepon" id="edit_telepon" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="edit_tempat_lahir" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                    <select name="jenis_kelamin" id="edit_jenis_kelamin" class="form-control">
                                        <option value="">Pilih</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_warga_negara" class="form-label">Warga Negara</label>
                                    <input type="text" name="warga_negara" id="edit_warga_negara" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="edit_pendidikan" class="form-label">Pendidikan Terakhir</label>
                                    <select name="pendidikan" id="edit_pendidikan" class="form-control">
                                        <option value="">Pilih</option>
                                        <option value="SD">SD</option>
                                        <option value="SMP">SMP</option>
                                        <option value="SMA/SMK">SMA/SMK</option>
                                        <option value="D3">D3</option>
                                        <option value="S1">S1</option>
                                        <option value="S2">S2</option>
                                        <option value="S3">S3</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="edit_alamat" class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" id="edit_alamat" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_kode_pos" class="form-label">Kode Pos</label>
                                    <input type="text" name="kode_pos" id="edit_kode_pos" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_nama_sekolah" class="form-label">Nama Sekolah/Instansi</label>
                                    <input type="text" name="nama_sekolah" id="edit_nama_sekolah" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Batal</span>
                        </button>
                        <button type="submit" class="btn btn-primary ms-1">
                            <i class="bx bx-check d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Update</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Pengajuan Sertifikat -->
    <div class="modal fade text-left" id="modal-submit-sertif" tabindex="-1" role="dialog" aria-labelledby="modalSubmitSertifLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h4 class="modal-title text-white" id="modalSubmitSertifLabel">Pengajuan Sertifikat</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <form id="formSubmitSertif">
                    <div class="modal-body">
                        <input type="hidden" name="peserta_id" id="sertif_peserta_id">
                        
                        <div class="form-group">
                            <label>Nama Peserta</label>
                            <input type="text" class="form-control" id="sertif_peserta_nama" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="sertif_program_id" class="form-label">Program <span class="text-danger">*</span></label>
                            <select name="program_id" id="sertif_program_id" class="form-select" required>
                                <option value="">Pilih Program</option>
                                {{-- We need $programs variable here. We must pass it from Controller --}}
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" data-schema="{{ $prog->schema_id }}">{{ $prog->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="sertif_schema_id" class="form-label">Skema <span class="text-danger">*</span></label>
                            <select name="schema_id" id="sertif_schema_id" class="form-select" required>
                                <option value="">Pilih Skema</option>
                                @foreach($schemas as $schema)
                                    <option value="{{ $schema->id }}">{{ $schema->judul }} ({{ $schema->nomor }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Otomatis terpilih jika Program memiliki relasi Skema.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                            <span class="d-none d-sm-block">Batal</span>
                        </button>
                        <button type="submit" class="btn btn-info ms-1">
                            <span class="d-none d-sm-block">Ajukan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>

@section('script')
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('mazer') }}/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        (function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const baseUrl = "{{ url('admin/peserta') }}";
            let table;

            function showToast(text, success = true) {
                Toastify({
                    text,
                    duration: 3000,
                    close: true,
                    gravity: "top",
                    position: "right",
                    backgroundColor: success ? "#4fbe87" : "#e74c3c",
                }).showToast();
            }

            function initDataTable() {
                table = $('#tbl_list').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('peserta.index') }}",
                        type: 'GET'
                    },
                    order: [[0, 'desc']],
                    columns: [
                        { data: "DT_RowIndex" },
                        { data: 'nama' },
                        { data: 'nik', defaultContent: '-' },
                        { data: 'email', defaultContent: '-' },
                        { data: 'telepon', defaultContent: '-' },
                        {
                            data: 'jenis_kelamin',
                            render: function (d) {
                                if (d === 'L') return 'Laki-laki';
                                if (d === 'P') return 'Perempuan';
                                return '-';
                            }
                        },
                        { data: 'action', orderable: false, searchable: false }
                    ]
                });
            }

            async function fetchJson(url, options = {}) {
                options.headers = Object.assign({
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                }, options.headers || {});

                const res = await fetch(url, options);
                if (!res.ok) {
                    const errText = await res.text();
                    throw new Error(errText || 'Network response was not ok');
                }
                return res.json();
            }

            // Edit button: use delegated listener and class selector to support multiple rows
            $(document).on('click', '.btn-edit-peserta', async function (e) {
                e.preventDefault();
                const id = $(this).data('id');
                try {
                    const json = await fetchJson(`${baseUrl}/${id}/edit`, { method: 'GET' });
                    const data = json.data || {};

                    $('#formEdit').attr('action', `${baseUrl}/${data.id}`);
                    $('#edit_nama').val(data.nama || '');
                    $('#edit_nik').val(data.nik || '');
                    $('#edit_email').val(data.email || '');
                    $('#edit_telepon').val(data.telepon || '');
                    $('#edit_tempat_lahir').val(data.tempat_lahir || '');
                    $('#edit_tanggal_lahir').val(data.tanggal_lahir || '');
                    $('#edit_jenis_kelamin').val(data.jenis_kelamin || '');
                    $('#edit_warga_negara').val(data.warga_negara || '');
                    $('#edit_pendidikan').val(data.pendidikan || '');
                    $('#edit_alamat').val(data.alamat || '');
                    $('#edit_kode_pos').val(data.kode_pos || '');
                    $('#edit_nama_sekolah').val(data.nama_sekolah || '');

                    $('#modal-edit').modal('show');
                } catch (err) {
                    console.error(err);
                    showToast('Gagal memuat data peserta', false);
                }
            });

            // Delete function
            window.deletePeserta = async function (id) {
                if (!confirm('Apakah Anda yakin ingin menghapus peserta ini?')) return;
                try {
                    const data = await fetchJson(`${baseUrl}/${id}`, { method: 'DELETE' });
                    if (data.success) {
                        showToast(data.success, true);
                        if (table) table.ajax.reload();
                    } else {
                        showToast(data.message || 'Terjadi kesalahan', false);
                    }
                } catch (err) {
                    console.error(err);
                    showToast('Gagal menghapus peserta', false);
                }
            };

            // Initialize when DOM ready
            $(function () {
                // initDataTable(); // Disabled as we are using the simple table above

                @if (session('success'))
                    showToast("{{ session('success') }}", true);
                @endif
                
                // Submission Modal Handler
                $(document).on('click', '.btn-submit-sertif', function() {
                    const id = $(this).data('id');
                    const nama = $(this).data('nama');
                    
                    $('#sertif_peserta_id').val(id);
                    $('#sertif_peserta_nama').val(nama);
                    $('#modal-submit-sertif').modal('show');
                });
                
                // Handle Program change to auto-select Schema
                $('#sertif_program_id').on('change', function() {
                    const selectedOption = $(this).find('option:selected');
                    const schemaId = selectedOption.data('schema');
                    if (schemaId) {
                        $('#sertif_schema_id').val(schemaId).trigger('change');
                    }
                });
                
                // Submit Form
                $('#formSubmitSertif').on('submit', async function(e) {
                    e.preventDefault();
                    const formData = new FormData(this);
                    
                    try {
                        const res = await fetch("{{ route('esertif.store') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                            },
                            body: formData
                        });
                        
                        const json = await res.json();
                        
                        if (json.success) {
                            showToast(json.message, true);
                            $('#modal-submit-sertif').modal('hide');
                        } else {
                            showToast(json.message || 'Gagal mengajukan sertifikat', false);
                        }
                    } catch (err) {
                        console.error(err);
                        showToast('Terjadi kesalahan sistem', false);
                    }
                });
            });
            
        })();
    </script>
@endsection
