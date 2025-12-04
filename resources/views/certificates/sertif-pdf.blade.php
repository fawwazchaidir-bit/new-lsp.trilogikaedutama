<!doctype html>
<html>
<head>
    <meta charset="utf-8">

    @php
        $isPdf = isset($is_pdf) && $is_pdf;

        // Helper universal
        function pdf_asset($path, $isPdf) {
            return $isPdf ? 'file://' . public_path($path) : asset($path);
        }
    @endphp

    {{-- Google Fonts hanya dipakai di web --}}
    @if(!$isPdf)
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
    @endif

    <style>
        @page { size: A4 portrait; margin: 0; }

        body {
            margin: 0;
            padding: 0;
            font-family: {{ $isPdf ? "'DejaVu Sans'" : "'Merriweather', serif" }};
        }

        .page {
            width: 210mm;
            height: 297mm;
            position: relative;
            background: url('{{ pdf_asset("image/certif/sertif-bg.png", $isPdf) }}') no-repeat center center;
            background-size: cover;
            padding: 30mm 20mm;
        }

        /* WEB VERSION = FLEX */
        @if(!$isPdf)
        .bottom-side {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        @endif

        /* PDF VERSION = TABLE (AMAN) */
        @if($isPdf)
        .pdf-table {
            width: 100%;
            margin-top: 20px;
        }
        @endif
    </style>
</head>

<body>

    {{-- ================= HALAMAN DEPAN ================= --}}
    <div class="page">

        <div style="text-align:center;">
            <img src="{{ pdf_asset('image/lpkk.png', $isPdf) }}" width="120">

            <h2 style="font-size:28px; font-weight:700; margin:10px 0;">
                SERTIFIKAT PELATIHAN
            </h2>

            <div style="font-size:12px; margin-bottom:20px;">
                {{ $esertif->no_sertifikat }}
            </div>

            <p>Dengan ini menyatakan bahwa,</p>

            <div style="font-size:28px; font-weight:900; margin:20px 0;">
                {{ $esertif->peserta->nama }}
            </div>

            <p>Telah mengikuti Pelatihan Berbasis Kompetensi<br>pada Kejuruan:</p>

            <div style="font-size:22px; font-weight:700; margin:20px 0;">
                {{ $esertif->program->title }}
            </div>

            <p>Dengan Hasil:</p>

            <div style="font-size:24px; font-weight:900; margin:20px 0;">
                {{ $hasil }}
            </div>

            <p>
                Mendapatkan Gelar Non - Akademik<br>
                <span style="font-size:18px; font-weight:900;">
                    {{ $gelar_non_akademik }}
                </span>
            </p>

            <div style="margin-top:30px; font-size:16px;">
                Yogyakarta, {{ \Carbon\Carbon::parse($esertif->tanggal_terbit)->translatedFormat('d F Y') }}
            </div>

            <div style="font-size:18px; font-weight:900;">
                {{ $lembaga }}
            </div>
        </div>

        {{-- ============ BAGIAN 3 KOLOM =============== --}}

        {{-- WEB (FLEX) --}}
        @if(!$isPdf)
        <div class="bottom-side">
            <div>
                <img src="{{ asset('image/certif/lalpk-akre.png') }}" width="90">
            </div>

            <div style="text-align:center;">
                <img src="{{ asset('image/certif/ttd.png') }}" width="180"><br>
                <div style="font-weight:900;">Fawwaz Chaidir, S.Psi.</div>
                <div>Direktur Utama</div>
            </div>

            <div>
                <img src="{{ asset('storage/' . $esertif->qr_code_path) }}" width="90">
            </div>
        </div>
        @endif

        {{-- PDF (TABLE SAFE) --}}
        @if($isPdf)
        <table class="pdf-table">
            <tr>
                <td width="33%" style="text-align:left;">
                    <img src="{{ pdf_asset('image/certif/lalpk-akre.png', $isPdf) }}" width="90">
                </td>

                <td width="33%" style="text-align:center;">
                    <img src="{{ pdf_asset('image/certif/ttd.png', $isPdf) }}" width="180"><br>
                    <div style="font-weight:900;">Fawwaz Chaidir, S.Psi.</div>
                    <div>Direktur Utama</div>
                </td>

                <td width="33%" style="text-align:right;">
                    <img src="{{ pdf_asset('storage/' . $esertif->qr_code_path, $isPdf) }}" width="90">
                </td>
            </tr>
        </table>
        @endif

    </div>



    {{-- ================= HALAMAN BELAKANG ================= --}}
    <div class="page">

        <h2 style="text-align:center; font-size:20px; font-weight:700; margin-bottom:10mm;">
            DAFTAR UNIT KOMPETENSI
        </h2>

        <table width="100%" border="1" cellspacing="0" cellpadding="5" style="font-size:12px; border-collapse: collapse;">
            <thead>
                <tr style="background:#efefef; font-weight:700;">
                    <td width="8%" align="center">NO</td>
                    <td width="30%" align="center">KODE UNIT</td>
                    <td align="center">JUDUL UNIT KOMPETENSI</td>
                    <td width="12%" align="center">JPL</td>
                </tr>
            </thead>

            <tbody>
                @foreach($unit_kompetensis as $i => $unit)
                <tr>
                    <td align="center">{{ $i + 1 }}</td>
                    <td>{{ $unit->kode }}</td>
                    <td>{{ $unit->judul }}</td>
                    <td align="center">8</td>
                </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="3" align="center" style="font-weight:700;">TOTAL</td>
                    <td align="center" style="font-weight:700;">{{ $total_jpl }}</td>
                </tr>
            </tfoot>
        </table>

    </div>

</body>
</html>
