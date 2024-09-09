@extends('layouts.admin.main')

@section('content')
<div class="card">
    <div class="card-header">
        <h3>Edit Pesan Program</h3>
    </div>
    <div class="card-body">
        <form id="form" action="#" method="POST">
            @csrf
            @method('PATCH')
            <div class="row">
                <div class="col-6">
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
                </div>
            </div>
    </div>
    @endsection