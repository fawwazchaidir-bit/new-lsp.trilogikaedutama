@extends('layouts.admin.main')
@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('style')
{{-- <link  href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet"> --}}
<link rel="stylesheet" href="{{asset('mazer')}}/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="{{asset('mazer')}}/assets/compiled/css/table-datatable-jquery.css">
<style>
    body.theme-dark p {
        margin-bottom: 0rem;
        margin-top: 0;
    }
</style>
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">Data Pendaftaran Langsung</div>

            <div class="card-body">
                {{-- <a href="{{ route('article.create') }}" class="btn btn-sm btn-success mb-2">Tambah Data</a> --}}
                <table id="tbl_list" class="table table-striped" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP/WA</th>
                            <th>Program</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal edit -->
<div class="modal fade" id="modal-edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formEdit" action="" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Assessment</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @csrf
                    @method('PUT')
                    <!-- <input type="hidden" id="card_id"> -->
                    <div class="row">
                        <div class="col-6">
                            <label>Nama</label>
                            <div class="form-group">
                                <input type="text" name="nama" id="nama_edit" class="form-control" readonly>
                                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-nama"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="email">Email</label>
                            <div class="form-group">
                                <input type="text" name="email" id="email_edit" class="form-control" readonly>
                                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-email"></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <label for="tempat_lahir">Tempat Lahir</label>
                            <div class="form-group">
                                <input name="tempat_lahir" id="tempat_lahir_edit" class="form-control" readonly>
                                <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-tempat_lahir"></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="text" name="tgl_lahir" id="tgl_lahir_edit" class="form-control" readonly>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-tgl_lahir"></div>
                        </div>
                        <div class="col-4">
                            <label for="no_hp">Nomor HP</label>
                            <input type="text" name="no_hp" id="no_hp_edit" class="form-control" readonly>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-no_hp"></div>
                        </div>
                        <div class="col-12">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat_edit" class="form-control" readonly></textarea>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-alamat"></div>
                        </div>
                        <div class="col-4">
                            <label for="pendidikan">Pendidikan</label>
                            <input type="text" name="pendidikan" id="pendidikan_edit" class="form-control" readonly>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-pendidikan"></div>
                        </div>
                        <div class="col-4">
                            <label for="nama_sekolah">Nama Sekolah</label>
                            <input type="text" name="nama_sekolah" id="nama_sekolah_edit" class="form-control" readonly>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-nama_sekolah"></div>
                        </div>
                        <div class="col-4">
                            <label for="program">Program</label>
                            <input type="text" name="program" id="program_edit" class="form-control" readonly>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-program"></div>
                        </div>
                        <div class="col-6">
                            <label for="harga">Harga</label>
                            <input type="text" name="harga" id="harga_edit" class="form-control" readonly>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-harga"></div>
                        </div>
                        <div class="col-6">
                            <label for="status">Status</label>
                            <input type="text" name="status" id="status_edit" class="form-control" readonly>
                            <div class="alert alert-danger mt-2 d-none" role="alert" id="alert-name-status"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">TUTUP</button>
                    <button type="submit" class="btn btn-primary" id="update">UPDATE</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
{{-- <script src="{{asset('mazer')}}/assets/extensions/datatables.net/js/jquery.dataTables.min.js"></script> --}}
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="{{asset('mazer')}}/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
{{-- <script src="{{asset('mazer')}}/assets/static/js/pages/datatables.js"></script> --}}
<script>
    $(document).ready(function() {
        $('#tbl_list').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ url()->current() }}',
            order: [
                [0, "desc"]
            ],
            columns: [{
                    data: "DT_RowIndex"
                },
                {
                    data: 'nama'
                },
                {
                    data: 'email'
                },
                {
                    data: 'no_hp'
                },
                {
                    data: 'program'
                },
                {
                    data: 'action'
                },
            ]
        });
    });

    $('body').on('click', '#btn-edit', function() {

        let id = $(this).data('id');
        // fetch detail post with ajax
        $.ajax({
            url: `/admin/pesan-program/${id}`,
            type: "GET",
            cache: false,
            success: function(response) {

                //fill data to form
                $('#nama_edit').val(response.data.nama);
                $('#email_edit').val(response.data.email);
                $('#tempat_lahir_edit').val(response.data.tempat_lahir);
                $('#tgl_lahir_edit').val(response.data.tgl_lahir);
                $('#no_hp_edit').val(response.data.no_hp);
                $('#alamat_edit').val(response.data.alamat);
                $('#pendidikan_edit').val(response.data.pendidikan);
                $('#nama_sekolah_edit').val(response.data.nama_sekolah);
                $('#program_edit').val(response.data.program);
                $('#harga_edit').val(response.data.harga);
                $('#status_edit').val(response.data.status);
                $('#formEdit').attr('action', `/admin/pesan-program/${response.data.id}`);

                //open modal
                $('#modal-edit').modal('show');
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        if ("{{session('success')}}") {
            Toastify({
                text: "{{ session('success') }}",
                duration: 3000, // Durasi toast dalam milidetik
                close: true, // Menampilkan tombol tutup
                gravity: "top", // Posisi toast (top, center, bottom)
                position: "right", // Posisi horizontal toast (left, center, right)
            }).showToast();
        }
    });

    function deletePost(postId) {
        var data = {};
        if (confirm('Apakah Anda yakin ingin menghapus posting ini?')) {
            // Menggunakan Fetch API untuk mengirim permintaan DELETE
            fetch('/admin/article/' + postId, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                })
                .then(response => {
                    if (response.ok) {
                        // Handle respons dari server jika diperlukan
                        console.log(response);

                    } else {
                        // Handle kesalahan jika diperlukan
                        console.error('Terjadi kesalahan:', response.statusText);
                    }
                })
                .catch(error => {
                    // Handle kesalahan jika diperlukan
                    console.error(error);
                });
        }
        location.reload();
    }
</script>
@endsection