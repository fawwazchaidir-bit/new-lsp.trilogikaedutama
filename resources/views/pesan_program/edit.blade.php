@extends('layouts.admin.main')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit Pesan Program</h3>
    </div>
    <div class="card-body">
        <form id="form" action="{{ route('pesan-program.update', $pesanProgram->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="row">
                @if ($status == 'manual')
                <div class="col-6">
                    <label for="">Manual payment</label>
                    <div class="form-group">
                        <input type="radio" class="btn-check" name="status" id="option1" value="paid_dp" {{$pesanProgram->status == 'paid_dp' ? 'checked' : ''}}>
                        <label class="btn btn-outline-success" for="option1">Paid DP</label>
                        <input type="radio" class="btn-check" name="status" id="option2" value="paid_full" {{$pesanProgram->status == 'paid_full' ? 'checked' : ''}}>
                        <label class="btn btn-outline-success" for="option2">Paid Full</label>
                        <input type="radio" class="btn-check" name="status" id="option3" value="canceled" {{$pesanProgram->status == 'canceled' ? 'checked' : ''}}>
                        <label class="btn btn-outline-danger" for="option3">Canceled</label>
                    </div>
                </div>
                @endif
                <!-- <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Nama</label>
                        <input type="text" name="nama" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">E-mail</label>
                        <input type="text" name="email" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Nomor Telepon</label>
                        <input type="text" name="no_telp" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Tanggal Lahir</label>
                        <input type="text" name="tgl_lahir" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Jenis Kelamin</label>
                        <input type="text" name="tempat_lahir" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Provesi</label>
                        <input type="text" name="tempat_lahir" class="form-control">
                    </div>
                </div> -->
            </div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection