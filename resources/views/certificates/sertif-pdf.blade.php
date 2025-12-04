<!doctype html>
<html>
<head>
<meta charset="utf-8">
{{-- <style>
@page { size: A4 portrait; margin: 0; }

body {
    margin: 0;
    padding: 0;
    font-family: "DejaVu Serif", serif;
}

.page {
    width: 210mm;
    height: 297mm;
    position: relative;
    background: url('{{ pdf_path("image/certif/sertif-bg.png") }}') no-repeat center center;
    background-size: 100% 100%;
    overflow: hidden;
}

.content {
    text-align: center;
    padding-top: 20mm;
}

/* Logo */
.logo {
    width: 35mm;
}

/* Teks Judul */
.title {
    font-size: 22pt;
    font-weight: bold;
    margin-top: 5mm;
}

/* Nomor sertif */
.sertif-no {
    font-size: 10pt;
    margin-top: 2mm;
    margin-bottom: 5mm;
}

/* Nama */
.name {
    font-size: 22pt;
    font-weight: bold;
    margin-top: 4mm;
    margin-bottom: 4mm;
}

.program {
    font-size: 18pt;
    font-weight: bold;
    margin-top: 4mm;
    margin-bottom: 4mm;
}

.hasil {
    font-size: 18pt;
    font-weight: bold;
    margin-top: 4mm;
    margin-bottom: 4mm;
}

.bottom-table {
    width: 100%;
    position: absolute;
    bottom: 30mm;
    left: 0;
}

.bottom-table td {
    text-align: center;
    vertical-align: top;
}

.lalpk-img { width: 30mm; }
.sign-ttd { width: 45mm; }
.qr-img { width: 28mm; }

.bottom-border-dpn {
    width: 90%;
    display: table;
    position: absolute;
    bottom: 5mm;
    left: 5%;
    height: 10mm;
}

.bottom-border-dpn .line {
    display: table-cell;
    width: 45%;
    background: #444;
    height: 2px;
    vertical-align: middle;
}

.bottom-border-dpn .ornament {
    display: table-cell;
    width: 10%;
    vertical-align: middle;
    height: 12mm;
}
</style> --}}

<style>
@page { size: A4 portrait; margin: 0; }
html, body {
    margin: 0;
    padding: 0;
    /* width: 794px; */
    height: 100%;
    font-family: "DejaVu Serif", serif;
}

/* Halaman A4 penuh */
.page {
    /* width: 595px;
    height: 842px; */
    width: 210mm;
    height: 297mm;
    /* position: absolute; */
    position: relative;
    overflow: hidden;
    /* gunakan path absolut file untuk wkhtmltopdf */
    background: url('{{ pdf_path("image/certif/sertif-bg-compressed.png") }}') no-repeat center center;
    background-size: 100% 100%;
    /* jangan beri padding besar pada page — kita atur ruang lewat konten dan posisi absolut */
    padding: 0;
    box-sizing: border-box;
}

/* Konten utama: atur area yang pasti berada di tengah atas dan tidak terlalu kecil */
.content {
    position: relative;
    width: 180mm;            /* memberikan side gutters 15mm kiri/kanan */
    margin: 24mm auto 0;     /* 24mm dari atas, auto center horisontal */
    text-align: center;
    box-sizing: border-box;
    top: 10mm;
}

/* Tipografi */
.logo { width: 32mm; display:block; margin: 0 auto 3mm; }
.title { font-size: 24pt; font-weight: 700; margin: 2mm 0; }
.sertif-no { font-size: 10pt; margin-bottom: 3mm; }
.name { font-size: 18pt; font-weight: 700; margin: 6mm 0 4mm; }
.program { font-size: 14pt; font-weight: 700; margin-bottom: 4mm; }
.hasil { font-size: 14pt; font-weight: 700; margin-bottom: 4mm; }
.tanggal { font-size: 10pt; margin-top: 6mm; }
.lembaga { font-size: 10pt; font-weight: 700; }

/* FOOTER AREA - gunakan posisi absolut untuk stabilitas */
.footer-wrapper {
    position: absolute;
    left: 15mm;                             /* sama dengan side gutter */
    right: 15mm;
    bottom: 18mm;                           /* jarak dari bawah media */
    height: 50mm;                           /* ruang footer fixed */
    box-sizing: border-box;
    display: block;
}

/* Footer internal as table untuk wkhtmltopdf safety */
.footer-table { width: 100%; border-collapse: collapse; }
.footer-table td { vertical-align: top; text-align: center; }

/* Ukuran gambar footer konsisten dalam mm */
.lalpk-img { width: 28mm; display:block; margin: 0 auto; }
.sign-ttd { width: 45mm; display:block; margin: 0 auto 2mm; }
.qr-img { width: 30mm; display:block; margin: 0 auto; }

/* Garis bawah ornament */
.bottom-border-dpn {
    position: absolute;
    left: 15mm;
    right: 15mm;
    bottom: 8mm;
    height: 3mm;
    display: table;
    width: calc(100% - 30mm);
}
.bottom-border-dpn .line {
    display: table-cell;
    width: 45%;
    vertical-align: middle;
    height: 2px;
    background: #444;
}
.bottom-border-dpn .ornament {
    display: table-cell;
    width: 10%;
    text-align: center;
    vertical-align: middle;
}

/* safe styling untuk tabel halaman belakang */
.table-kompetensi { width: 180mm; margin: 8mm auto 0; border-collapse: collapse; font-size: 9pt; }
.table-kompetensi th, .table-kompetensi td { border: 1px solid #000; padding: 4px 6px; }
.table-kompetensi th { background: #efefef; font-weight: 700; }
</style>

</head>

<body>

<div class="page">

    <div class="content">
        <img src="{{ pdf_path('image/lpkk.png') }}" class="logo">

        <div class="title">SERTIFIKAT PELATIHAN</div>

        <div class="sertif-no">{{ $esertif->no_sertifikat }}</div>

        <p>Dengan ini menyatakan bahwa,</p>

        <div class="name">{{ $esertif->peserta->nama }}</div>

        <p>Telah mengikuti Pelatihan Berbasis Kompetensi<br>pada Kejuruan,</p>

        <div class="program">{{ $esertif->program->title }}</div>

        <p>Dengan Hasil,</p>

        <div class="hasil">{{ $hasil }}</div>

        <p>Sehingga kepadanya diberikan Gelar Non - Akademik<br>
        <strong>{{ $gelar_non_akademik }}</strong></p>

        <div class="tanggal">Yogyakarta, {{ \Carbon\Carbon::parse($esertif->tanggal_terbit)->translatedFormat('d F Y') }}</div>
        <div class="lembaga">{{ $lembaga }}</div>
    </div>


    {{-- <table class="bottom-table">
        <tr>
            <td width="33%">
                <img src="{{ pdf_path('image/certif/lalpk-akre.png') }}" class="lalpk-img">
            </td>
            <td width="33%">
                <img src="{{ pdf_path('image/certif/ttd.png') }}" class="sign-ttd"><br>
                <strong>Fawwaz Chaidir, S.Psi.</strong><br>
                Direktur Utama
            </td>
            <td width="33%">
                <img src="{{ pdf_path('storage/'.$esertif->qr_code_path) }}" class="qr-img">
            </td>
        </tr>
    </table>

    <div class="bottom-border-dpn">
        <div class="line"></div>
        <img src="{{ pdf_path('image/certif/ornamen.png') }}" class="ornament">
        <div class="line"></div>
    </div> --}}

    <!-- footer wrapper -->
<div class="footer-wrapper">
    <table class="footer-table">
        <tr>
            <td width="33%" style="text-align:left;">
                <img src="{{ pdf_path('image/certif/lalpk-akre.png') }}" class="lalpk-img">
            </td>

            <td width="34%" style="text-align:center;">
                <img src="{{ pdf_path('image/certif/ttd.png') }}" class="sign-ttd">
                <div style="font-weight:700; font-size:10pt;">Fawwaz Chaidir, S.Psi.</div>
                <div style="font-size:9pt;">Direktur Utama</div>
            </td>

            <td width="33%" style="text-align:right;">
                <img src="{{ pdf_path('storage/'.$esertif->qr_code_path) }}" class="qr-img">
            </td>
        </tr>
    </table>
</div>

<div class="bottom-border-dpn">
    <div class="line"></div>
    <div class="ornament">
        <img src="{{ pdf_path('image/certif/ornamen.png') }}" style="height:12mm;">
    </div>
    <div class="line"></div>
</div>

</div>

</body>
</html>
