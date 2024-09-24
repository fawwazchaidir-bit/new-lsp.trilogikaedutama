@extends('layouts.admin.main')
@php

    if (substr($pesanProgram->no_hp, 0, 1) === '0') {
        $formattedPhoneNumber = '62' . ltrim($pesanProgram->no_hp, '0');

    }else{
        $formattedPhoneNumber = $pesanProgram->no_hp;
    }


// konfirmasi pembayaran
$message = 'Halo,%20saya%20ingin%20mengonfirmasi%20pembayaran%20untuk%20program%20' . urlencode($program->title) . '.';


@endphp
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
        <td>Nomor HP/WA</td>
        <td>:</td>
        <td>{{$pesanProgram->no_hp}}</td>
    </tr>
    <tr>
        <td>Tempat, Tanggal Lahir</td>
        <td>:</td>
        <td>{{ $pesanProgram->tempat_lahir }}, {{ \Carbon\Carbon::parse($pesanProgram->tgl_lahir)->translatedFormat('d F Y') }}</td>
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
        <td>Pendidikan Terakhir</td>
        <td>:</td>
        <td>{{$pesanProgram->pendidikan}}</td>
    </tr>
    <tr>
        <td>Nama Sekolah</td>
        <td>:</td>
        <td>{{$pesanProgram->nama_sekolah}}</td>
    </tr>
    <tr>
        <td>Alamat KTP</td>
        <td>:</td>
        <td>{{$pesanProgram->alamat_ktp}}</td>
    </tr>
    <tr>
        <td>Alamat Domisili</td>
        <td>:</td>
        <td>{{$pesanProgram->alamat_domisili}}</td>
    </tr>
    <tr>
        <td>Program</td>
        <td>:</td>
        <td>{{$program->title}}</td>
    </tr>
    <tr>
        <td>Harga</td>
        <td>:</td>
        <td>Rp {{ number_format($program->harga, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>
            <a href="https://wa.me/{{ $formattedPhoneNumber }}?text={{ $message }}" target="_blank" class="btn btn-success mt-4">
                <i class="fab fa-whatsapp"></i> Chat via WhatsApp
            </a>
        </td>
    </tr>
</table>

@endsection
