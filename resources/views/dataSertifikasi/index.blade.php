@extends('layouts.admin.main')
@section('content')
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5 class="alert-heading">Error!</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($belumAdaTandaTangan)
        <div class="alert alert-warning">
            Anda belum menyimpan tanda tangan. Pendaftaran yang Anda setujui akan dicetak dengan kotak tanda
            tangan kosong di PDF APL-01.
            <a href="{{ route('admin.profile.edit') }}" class="alert-link">Simpan tanda tangan di menu Profil</a>.
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Daftar Data Sertifikasi</h4>
            <a href="{{ route('apl.manual.create') }}" class="btn btn-success mt-2">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data APL Manual
            </a>
        </div>
        <div class="card-content">
            <!-- table head dark -->
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nomor</th>
                            <th>Nama</th>
                            <th>Nomor Skema</th>
                            <th>Judul</th>
                            <th>Aksi</th>
                            @if (config('services.web_utama.enabled'))
                                <th>Web Utama</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datas as $data)
                            <tr>
                                <td class="text-bold-500">{{ $loop->iteration }}</td>
                                <td class="text-bold-500">
                                    {{ $data->nama ?? $data->name }}
                                    @if (! $data->nama)
                                        <span class="badge bg-warning text-dark">Belum isi APL-01</span>
                                    @endif
                                </td>
                                <td class="text-bold-500">{{ $data->nomor_schema }}</td>
                                <td class="text-bold-500">{{ $data->judul_schema }}</td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="#" data-id="{{ $data->data_id }}" data-status="diterima"
                                            class="btn btn-status {{ $data->status == 'diterima' ? 'btn-success' : 'btn-secondary' }}">Diterima</a>
                                        <a href="#" data-id="{{ $data->data_id }}" data-status="tidak diterima"
                                            class="btn btn-status {{ $data->status == 'tidak diterima' ? 'btn-success' : 'btn-secondary' }}">Tidak
                                            Diterima</a>
                                    </div>
                                    <form action="{{ route('get.user.documents') }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="userId" value="{{ $data->user_id }}">
                                        <button type="submit" class="btn btn-primary" title="User ID: {{ $data->user_id }}">
                                            <i class="bi bi-file-earmark-check me-1"></i> Berkas
                                        </button>
                                    </form>
                                    {{-- @if ($data->status == 'daftar')
                                    <a href="#" class="btn icon btn-secondary updateStatusBtn" data-id={{ $data->id }}><i
                                            class="bi bi-square"></i> Rekomendasi</a>
                                    @elseif ($data->status == 'diterima')
                                    <a href="#" class="btn icon btn-success updateStatusBtn " data-id={{ $data->id }}><i
                                            class="bi bi-eye"></i></a>
                                    @else
                                    <a href="#" class="btn icon btn-danger updateStatusBtn " data-id={{ $data->id }}><i
                                            class="bi bi-eye"></i></a>
                                    @endif --}}
                                    {{-- <a href="#" class="btn icon btn-primary"><i class="bi bi-eye"></i></a> --}}
                                    <div class="btn-group">
                                        {{-- strategy fixed: menu tidak terpotong oleh .table-responsive --}}
                                        <button type="button" class="btn icon btn-info dropdown-toggle"
                                            data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'
                                            aria-expanded="false" title="Unduh PDF APL-01"
                                            @disabled($data->status != 'diterima')>
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" target="_blank"
                                                    href="{{ route('sertifikasi.pdf', $data->data_id) }}">Dengan blok admin</a></li>
                                            <li><a class="dropdown-item" target="_blank"
                                                    href="{{ route('sertifikasi.pdf', [$data->data_id, 'blok_admin' => 0]) }}">Tanpa blok admin</a></li>
                                        </ul>
                                    </div>
                                    <a href="" class="btn icon btn-danger" onclick="deletePost('{{ $data->id }}')"><i
                                            class="bi bi-trash"></i></a>
                                </td>
                                @if (config('services.web_utama.enabled'))
                                    <td>
                                        @if ($data->kirim_status === 'berhasil')
                                            <span class="badge bg-success">Terkirim</span>
                                        @elseif ($data->kirim_status === 'gagal')
                                            <span class="badge bg-danger">Gagal{{ $data->kirim_kode_http ? ' (' . $data->kirim_kode_http . ')' : '' }}</span>
                                            <small class="d-block text-muted">{{ $data->kirim_pesan }}</small>
                                        @else
                                            <span class="badge bg-secondary">Belum dikirim</span>
                                        @endif
                                        @if ($data->kirim_at)
                                            <small class="d-block text-muted">{{ \Carbon\Carbon::parse($data->kirim_at)->format('d-m-Y H:i') }}</small>
                                        @endif
                                        @if ($data->status === 'diterima')
                                            <form action="{{ route('sertifikasi.kirim-ulang', $data->data_id) }}" method="POST" class="mt-1">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Kirim ulang</button>
                                            </form>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Vertically Centered modal Modal -->
    <div class="modal fade" id="documentsModal" tabindex="-1" role="dialog" aria-labelledby="documentsModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentsModalTitle">
                        <i class="bi bi-file-earmark-check me-2"></i> Validasi Dokumen Persyaratan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="documentsLoading" class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div id="documentsContent" style="display:none;">
                        <h6 class="mb-3" id="userName"></h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 35%;">Bukti Persyaratan</th>
                                        <th style="width: 20%;" class="text-center">Ada</th>
                                        <th style="width: 25%;" class="text-center">Memenuhi Syarat</th>
                                        <th style="width: 20%;" class="text-center">Tidak Memenuhi</th>
                                    </tr>
                                </thead>
                                <tbody id="documentsList">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Example modal (keep for compatibility) -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true" style="display:none;">
        <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Vertically Centered
                    </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Close</span>
                    </button>
                    <button type="button" class="btn btn-primary ms-1" data-bs-dismiss="modal">
                        <i class="bx bx-check d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Accept</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('mazer') }}/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function () {
            // Delegasi ke document: berlaku untuk semua baris, juga setelah tabel digambar ulang.
            $(document).on('click', '.btn-status', function (event) {
                event.preventDefault();
                var id = $(this).data('id');
                var status = $(this).data('status');

                $(this).removeClass('btn-secondary').addClass('btn-primary');
                $(this).siblings().removeClass('btn-primary').addClass('btn-secondary');

                $.ajax({
                    url: '/admin/update_status_sertifikasi',
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        _method: "PATCH",
                        id: id,
                        status: status
                    },
                    success: function (response) {
                        console.log(response);
                        location.reload();
                    }
                })
            })
        });
    </script>
@endsection