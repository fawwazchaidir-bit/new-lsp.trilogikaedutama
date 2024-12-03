@extends('layouts.admin.main')

@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('style')
<link rel="stylesheet" href="{{ asset('mazer/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
<link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/table-datatable-jquery.css') }}">
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card shadow-lg rounded-3">
            <div class="card-header">
                <h5 class="mb-0">Data Iklan Facebook</h5>
            </div>
            <div class="card-body">
                <!-- Tambahkan tombol untuk menambah data -->
                <a href="{{ route('fbAds.create') }}" class="btn btn-success mb-3">Tambah Iklan</a>

                <!-- Tabel data -->
                <table id="tbl_list" class="table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Link</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- DataTable rows will be inserted dynamically -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="{{ asset('mazer/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
<script>
$(document).ready(function () {
    $('#tbl_list').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('fbAds.index') }}', // Mengambil data dari controller index()
        order: [[0, 'asc']], // Mengurutkan berdasarkan kolom pertama
        columns: [
            { data: 'DT_RowIndex', orderable: false },  // Kolom nomor urut
            { data: 'title' },       // Kolom judul
            { data: 'price' },       // Kolom harga
            // { data: 'image' },       // Kolom gambar
            { data: 'link' },        // Kolom link
            { data: 'action', orderable: false },      // Kolom aksi (edit, delete)
        ]
    });
});

// Fungsi untuk menghapus data menggunakan Fetch API
function deletePost(postId) {
    var data = {};
    if (confirm('Apakah Anda yakin ingin menghapus posting ini?')) {
        fetch('/admin/fbAds/' + postId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        })
        .then(response => {
            if (response.ok) {
                // Menghapus baris setelah data berhasil dihapus
                location.reload();
            } else {
                console.error('Terjadi kesalahan:', response.statusText);
            }
        })
        .catch(error => {
            console.error(error);
        });
    }
}
</script>
@endsection
