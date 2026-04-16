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
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <a href="{{ route('elemen-kompetensi.index', $elemen->unit_kompetensi_id) }}" class="btn btn-secondary btn-sm mb-3">Kembali ke Elemen</a>
                    <h5>Daftar Kriteria Unjuk Kerja pada Elemen: {{ $elemen->judul }}</h5>
                    <small>Unit Kompetensi: {{ $elemen->unitKompetensi->judul??'' }}</small>
                </div>
                <div class="card-body">
                    <a href="#" class="btn btn-sm btn-success mb-2" data-bs-toggle="modal" data-bs-target="#large">Tambah Data KUK</a>
                    <table id="tbl_list" class="table table-striped" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pernyataan KUK</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kuks as $kuk)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{ $kuk->pernyataan }}</td>
                            <td>
                                <a href="javascript:void(0)" class="btn icon btn-success" id="btn-edit-kuk" data-id="{{ $kuk->id }}" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="#" class="btn icon btn-danger" onclick="deleteKuk('{{ $kuk->id }}')" title="Hapus"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

<div class="me-1 mb-1 d-inline-block">
    <form action="{{ route('kuk.store') }}" method="post" id="form-create">    
        @csrf
        <div class="modal fade text-left" id="large" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel17" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel17">Tambah Kriteria Unjuk Kerja (KUK)</h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <i data-feather="x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="elemen_kompetensi_id" id="" value="{{ $elemen->id }}" hidden>
                        <label for="">Pernyataan KUK</label>
                        <textarea name="pernyataan" class="form-control" required rows="3"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Close</span>        
                        </button>
                        <button type="submit" class="btn btn-primary ms-1">
                            <i class="bx bx-check d-block d-sm-none"></i>       
                            <span class="d-none d-sm-block">Simpan</span>       
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="me-1 mb-1 d-inline-block">
    <form action="#" method="post" id="form-edit-kuk">
        @csrf
        @method('PUT')
        <div class="modal fade text-left" id="modal-edit" tabindex="-1" role="dialog"
            aria-labelledby="myModalLabel17" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="myModalLabel17">Edit Kriteria Unjuk Kerja (KUK)</h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <i data-feather="x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="elemen_kompetensi_id" id="" value="{{ $elemen->id }}" hidden>
                        <label for="">Pernyataan KUK</label>
                        <textarea name="pernyataan" id="edit_pernyataan" class="form-control" required rows="3"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                            <span class="d-none d-sm-block">Close</span>        
                        </button>
                        <button type="submit" class="btn btn-primary ms-1">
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
<script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script src="{{asset('mazer')}}/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>

<script>
    $('#tbl_list').DataTable();

    $('body').on('click', '#btn-edit-kuk', function () {
        let id = $(this).data('id');
        $.ajax({
            url: `/admin/kuk/${id}/edit`,
            type: "GET",
            cache: false,
            success:function(response){
                $('#edit_pernyataan').val(response.data.pernyataan);
                $('#form-edit-kuk').attr('action', '/admin/kuk/' + id);
                $('#modal-edit').modal('show');
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        if ("{{session('success')}}") {
            Toastify({
                text: "{{ session('success') }}",
                duration: 3000,
                close: true,
                gravity: "top",
                position: "right",
            }).showToast();
        }
    });

    function deleteKuk(id) {
        if (confirm('Apakah Anda yakin ingin menghapus KUK ini?')) {
            fetch('/admin/kuk/' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                })
                .then(response => {
                    location.reload();
                })
                .catch(error => {
                    console.error(error);
                    location.reload();
                });
        }
    }
</script>
@endsection
