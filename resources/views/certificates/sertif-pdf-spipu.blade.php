<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat // {{ $esertif->peserta->nama }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .name {
            font-size: 28px;
            font-weight: bold;
            margin: 20px 0;
        }

        .program, .hasil {
            font-size: 22px;
            font-weight: bold;
        }

        .text {
            font-size: 16px;
            line-height: 1.6;
        }

        .bottom-side {
            width: 100%;
            margin-top: 40px;
            text-align: center;
        }

        /* Tabel belakang */
        table {
            width: 90%;
            border-collapse: collapse;
            font-size: 12px;
        }

        table th, table td {
            border: 1px solid #000;
            padding: 4px;
        }

        table th {
            background: #efefef;
            text-align: center;
        }
    </style>

    @php
        function imgBase64($relativePath) {
            $path = public_path($relativePath);
            if (!file_exists($path)) return '';
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            return 'data:image/'.$type.';base64,'.base64_encode($data);
        }
    @endphp

</head>

<body>

{{-- =================== HALAMAN DEPAN =================== --}}
<page backimg="{{ public_path('image/certif/sertif-bg.png') }}"
      backimgx="0"
      backimgy="0"
      backimgw="210mm"
      backimgh="297mm">

    <div style="text-align:center; padding:45px">

        <img src="{{ public_path('image/lpkk.png') }}" style="width:120px">

        <h2 class="title">SERTIFIKAT PELATIHAN</h2>

        <div>{{ $esertif->no_sertifikat }}</div>

        <p>Dengan ini menyatakan bahwa,</p>

        <div class="name">{{ $esertif->peserta->nama }}</div>

        <p>Telah mengikuti Pelatihan Berbasis Kompetensi<br>pada Kejuruan,</p>

        <div class="program">{{ $esertif->program->title }}</div>

        <p>Dengan Hasil,</p>

        <div class="hasil">{{ $hasil }}</div>

        <p>
            Sehingga kepadanya diberikan Gelar Non - Akademik<br>
            <strong>{{ $gelar_non_akademik }}</strong>
        </p>

        <div style="margin-top:30px">
            Yogyakarta, {{ \Carbon\Carbon::parse($esertif->tanggal_terbit)->translatedFormat('d F Y') }}
        </div>

        <div style="font-weight:bold; margin-top:5px">{{ $lembaga }}</div>

        <div class="bottom-side">

            @if(!empty($qr_code_base64))
                <img src="{{ $qr_code_base64 }}" style="width:90px;height:90px">
            @else
                <img src="{{ imgBase64('storage/' . $esertif->qr_code_path) }}" style="width:90px;height:90px">
            @endif

            {{-- <img src="{{ public_path('storage/' . $esertif->qr_code_path, true) }}" style="width:90px"><br> --}}
            <strong>Fawwaz Chaidir, S.Psi.</strong><br>
            Direktur Utama
        </div>
    </div>

</page>


{{-- =================== HALAMAN BELAKANG =================== --}}
<page backimg="{{ public_path('image/certif/sertif-bg-belakang.png') }}"
      backimgx="0"
      backimgy="0"
      backimgw="210mm"
      backimgh="297mm">

    <div style="padding:25mm">

        <div style="text-align:center; font-size:20px; font-weight:bold; margin-bottom:10mm">
            DAFTAR UNIT KOMPETENSI
        </div>

        <div style="font-size:14px; margin-bottom:5mm">
            Acuan : {{ $acuan_skkni }}<br>
            Durasi :
            {{ \Carbon\Carbon::parse($esertif->program->start_date)->translatedFormat('d') }}
            -
            {{ \Carbon\Carbon::parse($esertif->program->end_date)->translatedFormat('d F Y') }}
            ({{ $total_jpl }} JPL)
        </div>

        <table>
            <thead>
            <tr>
                <th width="8%">NO</th>
                <th width="30%">KODE UNIT</th>
                <th>JUDUL UNIT KOMPETENSI</th>
                <th width="15%">JPL</th>
            </tr>
            </thead>
            <tbody>
            @foreach($unit_kompetensis as $index => $unit)
                <tr>
                    <td align="center">{{ $index + 1 }}</td>
                    <td>{{ $unit->kode }}</td>
                    <td>{{ $unit->judul }}</td>
                    <td align="center">8</td>
                </tr>
            @endforeach
            </tbody>
            <tfoot>
            <tr>
                <td colspan="3" align="center"><strong>TOTAL</strong></td>
                <td align="center"><strong>{{ $total_jpl }}</strong></td>
            </tr>
            </tfoot>
        </table>

        <div style="margin-top:20mm; display:flex; justify-content:space-between">
            <div>
                <div style="width:30mm;height:40mm;border:1px solid #000;text-align:center;font-size:11px">
                    Pas Foto<br>3x4
                </div>
            </div>

            <div style="text-align:center">
                <div style="font-weight:bold; text-decoration:underline;">
                    {{ $esertif->peserta->nama }}
                </div>
                <div>Tanda Tangan Pemilik</div>
            </div>

        </div>
    </div>

</page>

</body>
</html>
