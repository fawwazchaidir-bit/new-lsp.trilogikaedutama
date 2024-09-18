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
</style>
@endsection
@section('content')
{{--
<div class="card">
    <div class="card-header">
        <h4 class="card-title">Programs Management</h4>
        <!-- <button class="btn btn-success mt-2" data-bs-toggle="modal" data-bs-target="#inlineForm">Tambah</button> -->
        <a href="{{route('program.create')}}" class="btn btn-success mt-2">Tambah</a>
</div>
<div class="card-content">
    <!-- table head dark -->
    <div class="table-responsive">
        <table class="table mb-0" id="dataTable">
            <thead class="thead-dark">
                <tr>
                    <th>NO</th>
                    <th>NAMA</th>
                    <th>TANGGAL</th>
                    <th>GAMBAR</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($programs as $program)
                <tr>
                    <td class="text-bold-500">{{$program->title}}</td>
                    @if (!$program->image)
                    <td class="text-bold-500"><img class="rounded" src="{{asset('/image/img_default.jpg')}}" alt="" width="100px"></td>
                    @else
                    <td class="text-bold-500"><img class="rounded" src="{{asset('/image/program/'.$program->image)}}" alt="" width="100px"></td>
                    @endif
                    <td>
                        <a href="{{route('program.edit',$program->id)}}" class="btn icon btn-success"><i class="bi bi-pencil"></i></a>
                        <a href="" class="btn icon btn-danger" onclick="deletePost('{{$program->id}}')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                @endforeach

            </tbody>
        </table>
    </div>
</div>
</div>
--}}

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Data Program</h3>
            </div>

            <div class="card-body">
                <table id="dataTable" class="table table-striped" cellspacing="0" width="100%" data-base-url="{{ asset('image/program/')}}">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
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
                    data: 'created_at',
                    name: 'created_at',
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
        var data = {};
        if (confirm('Apakah Anda yakin ingin menghapus program ini?')) {
            // Menggunakan Fetch API untuk mengirim permintaan DELETE
            fetch('/admin/program/' + postId, {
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
