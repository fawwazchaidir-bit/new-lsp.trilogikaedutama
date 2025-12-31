@extends('layouts.admin.main')

@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('style')
<link rel="stylesheet" href="{{asset('mazer')}}/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="{{asset('mazer')}}/assets/compiled/css/table-datatable-jquery.css">
<style>
    body.theme-dark p {
        margin-bottom: 0rem;
        margin-top: 0;
    }

    .btn-konfirmasi {
        background-color: #6c757d;
        /* Default color */
    }

    .btn-konfirmasi.active {
        background-color: #28a745;
        /* Green color */
        border-color: #28a745;
    }
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                    <h3>Data Pendaftaran Langsung</h3>
                    <hr style="border: 2px solid #94bde9;">
                    <button type="button" class="btn btn-primary block" data-bs-toggle="modal"
                    data-bs-target="#default">
                    Export Excel
                    </button>
                    
                </div>
            <div class="card-body">
                <table id="tbl_list" class="table table-striped" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Program</th>
                            <th>Jadwal</th>
                            <th>Status</th>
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


<!--Basic Modal -->
<div class="modal fade text-left" id="default" tabindex="-1" role="dialog"
aria-labelledby="myModalLabel1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <form action="{{ route('pesan.program.export') }}" method="POST">
            @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel1">Date Range Filter</h5>
                <button type="button" class="close rounded-pill" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                   <div class="form-group">
                       <label for="start_date">Start Date</label>
                       <input type="date" name="start_date" class="form-control" id="start_date">
                   </div>
                   <div class="form-group">
                       <label for="end_date">End Date</label>
                       <input type="date" name="end_date" class="form-control" id="end_date">
                   </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Close</span>
                    </button>
                    <button type="submit" name="submit" class="btn btn-primary ms-1" data-bs-dismiss="modal">
                        <i class="bx bx-check d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Export</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- end modal --}}
@endsection

@section('script')
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="{{asset('mazer')}}/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#tbl_list').DataTable({
            processing: true,
            // serverSide: true,
            ordering: true,
            ajax: '{{ url()->current() }}',
            pageLength: 10
            ,

            columns: [{
                    data: "DT_RowIndex"
                },
                {
                    data: 'nama'
                },

                {
                    data: 'created_at'
                },
                {
                    data: 'program.title',
                },
                {
                    data: 'jadwal',
                },
                {
                    data: 'status',
                    className: 'status-column',
                },
                {
                    data: 'action'
                },
            ],

            paging: true,
        });

        // Handler untuk tombol export ke peserta
        $('#tbl_list tbody').on('click', '.export-to-peserta', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            if (!confirm('Export data pendaftar ini ke tabel peserta?')) return;

            $.ajax({
                url: '{{ route("pesan-program.export-to-peserta", [":id"]) }}'.replace(':id', id),
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        Toastify({ text: response.message, duration: 3000, close: true, gravity: "top", position: "right" }).showToast();
                        table.ajax.reload(null, false);
                    } else {
                        Toastify({ text: response.message || 'Gagal export', duration: 3000, close: true, gravity: "top", position: "right" }).showToast();
                    }
                },
                error: function(xhr) {
                    var msg = 'Terjadi kesalahan saat mengekspor.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    Toastify({ text: msg, duration: 4000, close: true, gravity: "top", position: "right" }).showToast();
                }
            });
        });

        // Event listener untuk tombol konfirmasi
        $(document).on('click', '.btn-konfirmasi', function(event) {
            event.preventDefault(); // Prevent default action if necessary
            $(this).toggleClass('active');
        });

        // Event listener dengan delegasi untuk tombol updateStatusBtn
        $('#tbl_list tbody').on('click', '.updateStatusBtn', function(event) {
            event.preventDefault(); // Mencegah tindakan default dari link
            var id = $(this).data('id');

            // Kirim permintaan AJAX untuk memperbarui status
            $.ajax({
                url: '{{ route("pesan-program.update-status", ":id") }}'.replace(':id', id),
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                data: {
                    _method: 'PATCH' // Menggunakan metode PUT
                },
                success: function(response) {
                    // Toggle kelas-kelas untuk tombol
                    $(this).toggleClass('btn-success btn-secondary');
                    // Toggle ikon tombol
                    $(this).find('i').toggleClass('bi-check-square bi-square');
                    $(this)
                        .closest('tr')
                        .find('.status-column')
                        .text(function(i, text) {
                            return text === 'paid' ? 'unpaid' : 'paid'
                        });

                    // Tampilkan pesan sukses atau perbarui tampilan jika perlu

                }.bind(this), // Mengikat konteks klik tombol
                error: function(xhr, status, error) {
                    console.error('There has been a problem with your AJAX request:', error);
                }
            });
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
        if (confirm('Apakah Anda yakin ingin menghapus posting ini?')) {
            fetch('/admin/pesan-program/' + postId, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                })
                .then(response => {
                    if (response.ok) {
                        console.log(response);
                    } else {
                        console.error('Terjadi kesalahan:', response.statusText);
                    }
                })
                .catch(error => {
                    console.error(error);
                });
        }
        location.reload();
    }
</script>
@endsection
