@extends('layouts.admin.main')
@section('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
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
</style>
@endsection
@section('content')

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Data Program</h3>
                <a href="{{route('program.create')}}" class="btn btn-success mt-2">Tambah</a>
            </div>

            <div class="card-body">
                <table id="dataTable" class="table table-striped" cellspacing="0" width="100%" data-base-url="{{ asset('image/program/')}}">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th># Jadwal</th>
                            <th>Tanggal</th>
                            <th>Jadwal Info</th>
                            <th>Status</th>
                            <th>Gambar</th>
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


@endsection
@section('script')
<script src=" https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js">
</script>
<script src="{{asset('mazer')}}/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        let baseUrl = $('#dataTable').data('base-url');
        $('#dataTable').DataTable({
            processing: true,
            // serverSide: true,
            ajax: "{{route('program.index')}}",
                columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'title',
                    name: 'title',
                    width: "30vw"
                },
                {
                    data: 'schedules_count',
                    name: 'schedules_count',
                    className: 'text-center'
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                },
                {
                    data: 'jadwal_info',
                    name: 'jadwal_info',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'status',
                    name: 'status',
                    className: 'status-column',
                },
                {
                    data: 'image',
                    name: 'image',
                    render: function(data) {
                        return '<img src="' + baseUrl + '/' + data + '" width="100" height="100"/>';
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    })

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

    function deleteProgram(postId) {
        if (!confirm('Apakah Anda yakin ingin menghapus program ini?')) return;
        const token = '{{ csrf_token() }}';
        fetch('/admin/program/' + postId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
        })
        .then(async response => {
            if (!response.ok) {
                const text = await response.text();
                throw new Error(text || response.statusText);
            }
            return response.json().catch(() => ({}));
        })
        .then(data => {
            Toastify({ text: data.message || 'Program berhasil dihapus', duration: 3000, close: true, gravity: "top", position: "right" }).showToast();
            // reload datatable if present
            if (window.$ && $.fn.dataTable && $('#dataTable').length) {
                $('#dataTable').DataTable().ajax.reload(null, false);
            } else {
                location.reload();
            }
        })
        .catch(error => {
            console.error('Delete error', error);
            Toastify({ text: 'Gagal menghapus program', duration: 3000, close: true, gravity: "top", position: "right" }).showToast();
        });
    }
</script>
@endsection
