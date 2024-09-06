@extends('layouts.admin.main')

@section('content')
<h1>Show Program</h1>
<table class="table">
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td>{{$pesanProgram->nama}}</td>
    </tr>
    <tr>
        <td>Email</td>
        <td>:</td>
        <td>{{$pesanProgram->email}}</td>
    </tr>
    <tr>
        <td>Alamat KTP</td>
        <td>:</td>
        <td>{{$pesanProgram->alamat_ktp}}</td>
    </tr>

    <tr>
        <td>Nomor HP/WA</td>
        <td>:</td>
        <td>{{$pesanProgram->no_hp}}</td>
    </tr>
    <tr>
        <td>Tempat, Tanggal Lahir</td>
        <td>:</td>
        <td>{{$pesanProgram->tempat_lahir}}, {{$pesanProgram->tgl_lahir}}</td>
    </tr>
    <tr>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>{{$pesanProgram->jenis_kelamin}}</td>
    </tr>
    <tr>
        <td>Profesi</td>
        <td>:</td>
        <td>{{$pesanProgram->profesi}}</td>
    </tr>
    <tr>
        <td>Instansi</td>
        <td>:</td>
        <td>{{$pesanProgram->instansi}}</td>
    </tr>
    <tr>
        <td>Alamat Domisili</td>
        <td>:</td>
        <td>{{$pesanProgram->alamat_domisili}}</td>
    </tr>
    <tr>
        <td>Pendidikan</td>
        <td>:</td>
        <td>{{$pesanProgram->pendidikan}}</td>
    </tr>
    <tr>
        <td>Nama Sekolah</td>
        <td>:</td>
        <td>{{$pesanProgram->nama_sekolah}}</td>
    </tr>
    <tr>
        <td>Program</td>
        <td>:</td>
        <td>{{$program->title}}</td>
    </tr>
    <tr>
        <td>Harga</td>
        <td>:</td>
        <td>Rp {{$program->harga}}</td>
    </tr>
</table>
@endsection