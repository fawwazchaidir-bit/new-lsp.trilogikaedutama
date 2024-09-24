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
                        <label for="basicInput">Email</label>
                        <input type="text" name="email" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Nomor HP/WA</label>
                        <input type="text" name="nomor_hp/wa" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Tempat, Tanggal Lahir</label>
                        <input type="date" name="tempat_tanggal_lahir" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin:</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Profesi</label>
                        <input type="text" name="profesio" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Instansi</label>
                        <input type="text" name="instansi" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                    <label for="jenis_kelamin">Pendidikan Terakhir</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                    <option value="">Pilih pendidikan</option>
                    <option value="Laki-laki">SMA</option>
                    <option value="Laki-laki">D3</option>
                    <option value="Laki-laki">D4/S1</option>
                    <option value="Laki-laki">S2</option>
                    <option value="Perempuan">S3</option>
                    </select>
                </div>
            </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Nama Sekolah</label>
                        <input type="text" name="nama_sekolah" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Program</label>
                        <input type="text" name="program" class="form-control">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Alamat KTP</label>
                        <textarea name="alamat_ktp" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="basicInput">Alamat KTP</label>
                        <textarea name="alamat_ktp" class="form-control" rows="4"></textarea>
                    </div>
                </div>

                <div class="col-6">
                    <div class="form-group">
                        <label for="basicInput">Harga</label>
                        <input type="text" name="harga" class="form-control">
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-primary btn-sm">Large button</button>
    </div>
    @endsection
