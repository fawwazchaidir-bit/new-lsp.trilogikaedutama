<!DOCTYPE html>
<html>

<head>
    {{-- <link rel="stylesheet" href="{{ asset('bootstrap3/css/bootstrap.min.css') }}">
    <script src="{{ asset('bootstrap3/js/bootstrap.min.js') }}"></script> --}}
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;

        }

        .bg-cyan-white {
            background-color: rgb(138, 220, 193);
        }

        /* coba start */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo {
            width: 120px;
            text-align: center;
            vertical-align: middle;
        }

        .logo img {
            width: 90px;
        }

        .kop-text {
            text-align: center;
            vertical-align: middle;
        }

        .kop-text .line-1 {
            font-size: 12pt;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .kop-text .line-2 {
            font-size: 18pt;
            font-weight: bold;
            margin: 6px 0;
        }

        .kop-text .line-3 {
            font-size: 10pt;
            margin-top: 4px;
        }

        .kop-text .line-4 {
            font-size: 10pt;
            margin-top: 2px;
        }

        .divider {
            margin-top: 12px;
            border-top: 3px solid #000;
        }

        /* coba end */
        /* .bg-image {
            background-image: url('image/lpk_te.png');
            width: 100%;
            height: 100%;
            background-size: contain;
             */
        /* Adjust to cover or contain based on your requirement */
        /* background-repeat: no-repeat;
            background-position: center center;
            opacity: 0.1;
            position: absolute;
            
        } */

        table {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            /* border: 1px solid #dddddd; */
            text-align: left;
            padding: 4px;
        }


        /* tr:nth-child(even) {
            background-color: #dddddd;
        } */
        .page-break {
            page-break-after: always;
        }

        .uppercase {
            text-transform: uppercase;
        }

        .flex-container {
            display: flex;
        }

        .text-center>* {
            text-align: center;
        }

        .footer-red {
            position: fixed;
            width: 100%;
            bottom: 0;
            left: 0;
        }

        .table-border {
            border: 1px solid #7c7c7c;
        }

        .table-border tr td {
            border: 1px solid #7c7c7c;
            /* Atur ketebalan dan warna border sel sesuai kebutuhan */
        }

        .table-border tr th {
            border: 1px solid #7c7c7c;
        }

        .capitalize {
            text-transform: capitalize;
        }
    </style>
</head>
@php
    use Carbon\Carbon;
    $tanggal_lahir = Carbon::parse($user->tanggal_lahir)->locale('id')->isoFormat('DD MMMM YYYY');
@endphp

<body>
    <div class="bg-image">
    </div>
    {{-- coba start --}}
    <table class="kop-table">
        <tr>
            <td class="logo">
                <img src="{{ public_path('front/assets/images/kop-lpk.png') }}" alt="Logo">
            </td>
            <td class="kop-text">
                <div class="line-1">LEMBAGA PELATIHAN BERBASIS KOMPETENSI</div>
                <div class="line-2">TRILOGIKA EDUTAMA</div>
                <div class="line-3">
                    Jl. Kabupaten, Jambon 01/21, Trihanggo, Gamping, Sleman, Yogyakarta 55291
                </div>
                <div class="line-4">
                    Telp. 0857-0124-6319 (Hotline)<br>
                    Email: info@trilogikaedutama.id, Website: trilogikaedutama.id
                </div>
            </td>
        </tr>
    </table>

    <div class="divider"></div>
    <br>
    {{-- coba end --}}

    <b>FR.APL.01. PERMOHONAN SERTIFIKASI KOMPETENSI</b>
    <br>
    <b>Bagian 1 : Rincian Data Pemohon Sertifikasi</b>
    <p>Pada bagian ini, cantumkan data pribadi, data pendidikan formal serta data pekerjaan anda pada saat ini.</p>
    <table>
        <tr>
            <td style="width: 5%"><b>a.</b></td>
            <td style="width: 30%"><b>Data Pribadi</b></td>
            <td style="width: 5%"></td>
            <td style="width: 60%"></td>
        </tr>
        <tr>
            <td></td>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td>{{ $user->nama }}</td>
        </tr>
        <tr>
            <td></td>
            <td>No. KTP/NIK/Paspor</td>
            <td>:</td>
            <td>{{ $user->nik }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Tempat / Tgl. Lahir</td>
            <td>:</td>
            <td>{{ $user->tempat_lahir }} / {{ $tanggal_lahir }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td>
                @if ($user->jenis_kelamin == 'L')
                    <p>Laki-laki/<del>Perempuan</del></p>
                @else
                    <p><del>Laki-laki</del>/Perempuan</p>
                @endif
            </td>
        </tr>
        <tr>
            <td></td>
            <td>Kebangsaan</td>
            <td>:</td>
            <td>{{ $user->warga_negara }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $user->alamat }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Kelurahan</td>
            <td>:</td>
            <td>{{ $user->kalurahan }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Kecamatan</td>
            <td>:</td>
            <td>{{ $user->kecamatan }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Kabupaten</td>
            <td>:</td>
            <td>{{ $user->kabupaten }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Provinsi</td>
            <td>:</td>
            <td>{{ $user->provinsi }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Nomor Telepon</td>
            <td>:</td>
            <td>{{ $user->telepon }}</td>
        </tr>
        <tr>
            <td></td>
            <td>E-mail</td>
            <td>:</td>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Kualifikasi Pendidikan</td>
            <td>:</td>
            <td>{{ $user->pendidikan }}</td>
        </tr>
        <tr>
            <td><strong>b.</strong></td>
            <td><strong>Data Pekerjaan Sekarang</strong></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td>Nama Institusi / Perusahaan</td>
            <td>:</td>
            <td>{{ $dataKerja->nama_institusi ?? '-' }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $dataKerja->jabatan ?? '-' }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Alamat Kantor</td>
            <td>:</td>
            <td>{{ $dataKerja->alamat_kantor ?? '-' }}</td>
        </tr>
        <tr>
            <td></td>
            <td>No. Telepon</td>
            <td>:</td>
            <td>{{ $dataKerja->tlp_kantor ?? '-' }}</td>
        </tr>
        <tr>
            <td></td>
            <td>E-mail</td>
            <td>:</td>
            <td>{{ $dataKerja->email_kantor ?? '-' }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Fax</td>
            <td>:</td>
            <td>{{ $dataKerja->fax_kantor ?? '-' }}</td>
        </tr>
    </table>
    <div class="footer-red">
        <hr style="height:4px;border-width:0;background-color:rgb(29, 228, 145); ">
        <div style="font-size: 0.7em;">Trilogika Edutama {{ Carbon::now()->isoFormat('YYYY') }}</div>
    </div>


    {{-- bagian 2 --}}
    <div class="page-break"></div>
    <div class="flex-container" style="font-size: 10pt;">
        <div class="bg-image"></div>
        <b>Bagian 2 : Data Skema</b>
        <p>Daftar Unit Kompetensi sesuai kemasan pada skema Uji Kompetensi untuk mendapatkan pengakuan sesuai dengan latar belakang pendidikan, pelatihan serta pengalaman kerja yang anda miliki.</p>
        <table class="table-border" style="font-size: 10pt;">
            <tr>
                <td rowspan="2">Skema Sertifikasi <br>
                    <p class="uppercase">( {{ $schema->jenis }} )</p>
                </td>
                <td>Judul</td>
                <td>:</td>
                <td><b>{{ $schema->judul }}</b></td>
            </tr>
            <tr>
                <td>Nomor</td>
                <td>:</td>
                <td>{{ $schema->nomor }}</td>
            <tr>
                <td colspan="2">Tujuan Asesmen</td>

                <td>:</td>
                <td class="capitalize"><b>{{ $dataSertif->tujuan }}</b></td>
            </tr>
        </table>
        <br>
        <b>Daftar Unit Kompetensi sesuai kemasan:</b>
        <table class="table-border">
            <tr class="bg-cyan-white">
                <th><b>No</b></th>
                <th><b>Kode Unit</b></th>
                <th><b>Judul Unit</b></th>
                <th><b>Jenis Standar</b></th>
            </tr>
            @foreach ($schema->unitKompetensis as $unit)
                <tr>
                    <td style="text-align: center">{{ $loop->iteration }}</td>
                    <td>{{ $unit->kode }}</td>
                    <td>{{ $unit->judul }}</td>
                    <td>{{ $unit->jenis_standar }}</td>
                </tr>
            @endforeach
        </table>
        <br>
        <b>Bagian 3: Bukti Kelengkapan Pemohon <br>Bukti Persyaratan Dasar Pemohon</b>
        <table class="table-border">
            <tr class="text-center bg-cyan-white">
                <th rowspan="2" width="5%">No</th>
                <th rowspan="2" width="40%">Bukti Persyaratan Dasar</th>
                <th colspan="2" width="30%">Ada</th>
                <th rowspan="2" width="25%">Tidak Ada</th>
            </tr>
            <tr class="text-center bg-cyan-white">
                <td><b>Memenuhi Syarat</b></td>
                <td><b>Tidak Memenuhi Syarat</b></td>
            </tr>
            @foreach ($buktiDocs as $index => $doc)
                <tr>
                    <td style="text-align: center">{{ $index + 1 }}</td>
                    <td>{{ $doc['label'] }}</td>
                    <td style="text-align: center">
                        <input type="checkbox" {{ $doc['status'] === 'memenuhi_syarat' ? 'checked' : '' }} disabled>
                    </td>
                    <td style="text-align: center">
                        <input type="checkbox" {{ $doc['status'] === 'tidak_memenuhi_syarat' ? 'checked' : '' }}
                            disabled>
                    </td>
                    <td style="text-align: center">
                        @if ($doc['status'] === 'tidak_ada')
                            ✓
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
        <br>
        <table class="table-border">
            <tr>
                <td rowspan="3" width="50%" style="vertical-align: baseline"><b>Rekomendasi (diisi oleh LSP):</b><br>
                    Berdasarkan ketentuan persyaratan dasar, <br>maka pemohon:<br>
                    @if ($dataSertif->status == 'diterima')
                        <b>Diterima / <del>Tidak diterima</del></b>
                    @else
                        <b><del>Diterima</del> / Tidak Diterima</b>
                    @endif
                    sebagai peserta sertifikasi
                </td>
                <td colspan="2"><b>Pemohon / Kandidat</b></td>
            </tr>
            <tr>
                <td width="20%">Nama</td>
                <td width="30%" style="font-size: 9pt;"><b>{{ $user->nama ?? '-' }}</b></td>

            </tr>
            <tr>
                <td>Tanda Tangan/ Tanggal</td>
                <td height="60px" style="text-align: center">
                    @if ($dataSertif->status == 'diterima' && !empty($signatureData))
                        <img src="{{ $signatureData }}" style="height:50px;">
                    @endif
                    <br>
                    <a style="font-size: 10px;" >{{ $createdAt ?? '-' }}</a>
                </td>
            </tr>
            
            <tr>
                <td rowspan="3" width="60%" style="vertical-align: baseline"><b>Catatan :</b></td>
                <td colspan="2"><b>Admin</b></td>
            </tr>
            <tr>
                <td>Nama</td>
                {{-- <td><b>{{ $adminName ?? '-' }}</b></td> --}}
                <td style="font-size: 9pt;"><b>Ariska Hanum Pramesti, S.Si.</b></td>
            </tr>
            <tr>
                <td>Tanda Tangan/ Tanggal</td>
                <td height="60px" style="text-align: center">
                    <img src="{{ public_path('front/assets/images/ttd-ariska.png') }}" style="height:50px;">
                <br>
                    <a style="font-size: 10px; ">{{ $updatedAt ?? '-' }}</a>
                </td>
            </tr>
            
        </table>
    </div>
    {{-- <div class="page-break"></div>
    <div class="flex-container">
        <div class="bg-image"></div>
        </table>
        <table class="table-border">
            <tr>
                <td rowspan="3" width="50%" style="vertical-align: baseline"><b>Rekomendasi (diisi oleh LSP):</b>
                    Berdasarkan ketentuan persyaratan dasar, maka pemohon:
                    @if ($dataSertif->status == 'diterima')
                        <b>Diterima / <del>Tidak diterima</del></b>
                    @else
                        <b><del>Diterima</del> / Tidak Diterima</b>
                    @endif
                    sebagai peserta sertifikasi
                </td>
                <td colspan="2"><b>Pemohon / Kandidat</b></td>
            </tr>
            <tr>
                <td width="20%">Nama</td>
                <td width="30%" style="font-size: 12px;"><b>{{ $user->nama ?? '-' }}</b></td>

            </tr>
            <tr>
                <td>Tanda Tangan</td>
                <td height="60px">
                    @if ($dataSertif->status == 'diterima' && !empty($signatureData))
                        <img src="{{ $signatureData }}" style="height:50px;">
                    @endif
                    <br>
                    <a style="font-size: 10px;" >{{ $createdAt ?? '-' }}</a>
                </td>
            </tr>
            
            <tr>
                <td rowspan="3" width="60%" style="vertical-align: baseline"><b>Catatan :</b></td>
                <td colspan="2"><b>Admin</b></td>
            </tr>
            <tr>
                <td>Nama</td>
               
                <td style="font-size: 12px;"><b>Ariska Hanum Pramesti, S.Si.</b></td>
            </tr>
            <tr>
                <td>Tanda Tangan</td>
                <td height="60px">
                <br>
                    <a style="font-size: 10px; ">{{ $updatedAt ?? '-' }}</a>
                </td>
            </tr>
            
        </table>
    </div> --}}
</body>

</html>
