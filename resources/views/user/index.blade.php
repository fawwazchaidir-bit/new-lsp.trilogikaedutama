@extends('layouts.admin.main')
@section('meta')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('style')
    {{--
    <link href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet"
        href="{{ asset('mazer') }}/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('mazer') }}/assets/compiled/css/table-datatable-jquery.css">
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
                <div class="card-header">
                    <h4 class="card-title">Daftar User</h4>
                </div>
                <div class="card-body">
                    <!-- <a href="#" class="btn btn-sm btn-success mb-4" data-bs-toggle="modal" data-bs-target="#large">
                                <i class="bi bi-plus-circle me-1"></i> Tambah
                                Data</a> -->
                    <table id="tbl_list" class="table table-striped" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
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

    <!--Modal lg size -->
    <div class="me-1 mb-1 d-inline-block">
        <!-- Button trigger for large size modal -->
        <!--large size Modal -->
        <!-- <form action="#" method="post" id="">
                @csrf
                <div class="modal fade text-left" id="large" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myModalLabel17">Edit User</h4>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>
                            </div>
                            <div class="modal-body">
                                <label for="">Judul</label>
                                <input type="text" name="judul" class="form-control">
                                <label for="">Nomor</label>
                                <input type="text" name="nomor" class="form-control">
                                <label for="">Jenis</label>
                                <select name="jenis" id="jenis" class="form-control">
                                    <option value="kkni">KKNI</option>
                                    <option value="klaster">Klaster</option>
                                    <option value="okupasi">Okupasi</option>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                    <i class="bx bx-x d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Close</span>
                                </button>
                                <button type="submit" class="btn btn-primary ms-1" data-bs-dismiss="modal">
                                    <i class="bx bx-check d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Simpan</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form> -->
    </div>

    <div class="me-1 mb-1 d-inline-block">
        <!-- Button trigger for large size modal -->
        <!--large size Modal -->
        <form action="" method="post" id="formEdit">
            @csrf
            @method('PUT')
            <div class="modal fade text-left" id="modal-edit" tabindex="-1" role="dialog" aria-labelledby="myModalLabel17"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel17">Edit Role User</h4>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                <i data-feather="x"></i>
                            </button>
                        </div>
                        <div class="modal-body">
                            <label for="">Nama</label>
                            <input type="text" name="nama" class="form-control" id="nama" readonly>
                            <label for="">Email</label>
                            <input type="text" name="email" class="form-control" id="email" readonly>
                            <label for="">Role</label>
                            <select name="role" id="role" class="form-control">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                <i class="bx bx-x d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Close</span>
                            </button>
                            <button type="submit" class="btn btn-primary ms-1" data-bs-dismiss="modal">
                                <i class="bx bx-check d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Simpan</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('script')
    {{--
    <script src="{{asset('mazer')}}/assets/extensions/datatables.net/js/jquery.dataTables.min.js"></script> --}}
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('mazer') }}/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    {{--
    <script src="{{asset('mazer')}}/assets/static/js/pages/datatables.js"></script> --}}
    <script>
        $(document).ready(function () {
            $('body').on('click', '.updateStatusBtn', function () {
                event.preventDefault(); // Mencegah tindakan default dari link
                var id = $(this).data('id');
                // Kirim permintaan AJAX untuk memperbarui status
                $.ajax({
                    // url: '{{ route('schema.status', ':id') }}'.replace(':id', id),
                    url: '/admin/schema-status/' + id,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    data: {
                        // Kirim data apa pun yang Anda butuhkan untuk menentukan status
                        _method: 'PATCH', // Menggunakan metode PUT
                    },
                    success: function (response) {
                        // Toggle kelas-kelas untuk tombol
                        $(this).toggleClass('btn-primary btn-secondary');
                        // Toggle ikon tombol
                        $(this).find('i').toggleClass('bi-eye bi-eye-slash');
                        // Tampilkan pesan sukses atau perbarui tampilan jika perlu
                        // console.log(response);
                    }.bind(this), // Mengikat konteks klik tombol
                    error: function (xhr, status, error) {
                        console.error('There has been a problem with your AJAX request:',
                            error);
                    }
                });
            });
        });

        $(document).ready(function () {
            $('#tbl_list').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('user.index') }}",
                    type: 'GET',
                },
                order: [
                    [0, "desc"]
                ],
                columns: [{
                    data: "DT_RowIndex"
                },
                {
                    data: 'name'
                },
                {
                    data: 'email'
                },
                {
                    data: 'role'
                },
                {
                    data: 'action'
                },
                ]
            });
        });


        $('body').on('click', '#btn-edit-post', function () {

            let id = $(this).data('id');

            //fetch detail post with ajax
            $.ajax({
                url: `/admin/user/${id}/edit`,
                type: "GET",
                cache: false,
                success: function (response) {

                    //fill data to form
                    $('#formEdit').attr('action', `/admin/user/${response.data.id}`);
                    $('#nama').val(response.data.name);
                    $('#email').val(response.data.email);
                    $('#role option').each(function () {
                        // Jika nilai opsi cocok dengan nilai yang diterima dari respons JSON
                        if ($(this).val() == response.data.role) {
                            // Atur opsi tersebut sebagai yang dipilih
                            $(this).prop('selected', true);
                        } else {
                            // Pastikan opsi tersebut tidak dipilih
                            $(this).prop('selected', false);
                        }
                    });

                    //open modal
                    $('#modal-edit').modal('show');
                }
            });
        });


        document.addEventListener('DOMContentLoaded', function () {
            if ("{{ session('success') }}") {
                Toastify({
                    text: "{{ session('success') }}",
                    duration: 3000, // Durasi toast dalam milidetik
                    close: true, // Menampilkan tombol tutup
                    gravity: "top", // Posisi toast (top, center, bottom)
                    position: "right", // Posisi horizontal toast (left, center, right)
                }).showToast();
            }
        });

        function deleteUser(id) {
            var data = {};
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                // Menggunakan Fetch API untuk mengirim permintaan DELETE
                fetch('/admin/user/' + id, {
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