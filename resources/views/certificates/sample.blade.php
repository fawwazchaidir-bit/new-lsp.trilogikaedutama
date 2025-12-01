<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Kompetensi (Contoh)</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; margin:0; padding:0; color:#222; }
        .page-wrapper { width: 210mm; min-height: 297mm; position: relative; background: #fff url('{{ asset('image/img_default.jpg') }}') center/cover no-repeat; }
        .inner { padding: 18mm 18mm 25mm; position: relative; z-index: 2; }
        .border-frame { position:absolute; inset:8mm; border:4px double #b30000; border-radius:8px; }
        h1.title { font-size: 30px; text-transform: uppercase; letter-spacing: 2px; margin:0 0 8px; color:#b30000; }
        h2.subtitle { font-size:18px; font-weight:400; margin:0 0 24px; color:#444; }
        .logo-block { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        .logo-block img { max-height:70px; }
        .certificate-number { text-align:right; font-size:12px; font-style:italic; margin-top:-12px; }
        .recipient-name { font-size:26px; font-weight:700; text-align:center; margin:18px 0 6px; }
        .recipient-meta { text-align:center; font-size:14px; color:#555; margin-bottom:22px; }
        .program-box { background:#f8f8f8; border-left:6px solid #b30000; padding:14px 18px; margin:0 auto 26px; width:80%; }
        .program-box strong { display:block; font-size:16px; margin-bottom:6px; }
        .description { font-size:13px; line-height:1.55; text-align:justify; margin:0 0 28px; }
        .signatures { display:flex; justify-content:space-around; margin-top:40px; }
        .sig { text-align:center; width:32%; }
        .sig .line { margin:60px 0 6px; border-bottom:1px solid #555; }
        .sig .name { font-weight:600; }
        .qr-block { position:absolute; bottom:22mm; right:18mm; text-align:center; font-size:10px; }
        .qr-placeholder { width:90px; height:90px; border:1px solid #ccc; display:flex; align-items:center; justify-content:center; font-size:10px; color:#777; }
        footer { position:absolute; bottom:10mm; left:0; right:0; text-align:center; font-size:10px; color:#666; }
        .watermark { position:absolute; inset:0; opacity:0.06; display:flex; align-items:center; justify-content:center; font-size:120px; font-weight:700; color:#b30000; pointer-events:none; }
        /* Screen preview helpers */
        @media screen { body { background:#e5e5e5; padding:20px; } .page-wrapper { box-shadow:0 0 10px rgba(0,0,0,.15); margin:0 auto; } }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="watermark">TRILOGIKA</div>
    <div class="border-frame"></div>
    <div class="inner">
        <div class="logo-block">
            <img src="{{ asset('newfront/assets/img/logo.png') }}" alt="Logo Utama">
            <img src="{{ asset('newfront/assets/img/clients/client-1.png') }}" alt="Logo Mitra">
        </div>
        <div class="certificate-number">Nomor: T-E/DUMMY/2025-0001</div>
        <h1 class="title">Sertifikat Kompetensi</h1>
        <h2 class="subtitle">Diberikan sebagai pengakuan atas pencapaian dan kelulusan evaluasi kompetensi</h2>

        <div class="recipient-name">[NAMA PESERTA]</div>
        <div class="recipient-meta">NIK: [1234567890123456] &nbsp; | &nbsp; Email: [email@contoh.com]</div>

        <div class="program-box">
            <strong>Program / Skema:</strong>
            <div>"[Judul Program Pelatihan atau Skema Sertifikasi]"</div>
            <small>Tanggal Pelaksanaan: [01 - 03 Januari 2025] &middot; Lokasi: [Yogyakarta / Online]</small>
        </div>

        <p class="description">
            Peserta di atas telah mengikuti rangkaian kegiatan pelatihan / uji kompetensi sesuai dengan standar yang berlaku
            dan dinyatakan <strong>LULUS</strong> berdasarkan hasil asesmen akhir. Sertifikat ini diterbitkan untuk
            mendukung peningkatan kualitas sumber daya manusia dan dapat digunakan sebagaimana mestinya sesuai ketentuan.
        </p>

        <div class="signatures">
            <div class="sig">
                <div class="line"></div>
                <div class="name">[Nama Penanggung Jawab]</div>
                <div class="role">Direktur</div>
            </div>
            <div class="sig">
                <div class="line"></div>
                <div class="name">[Nama Koordinator]</div>
                <div class="role">Koordinator Program</div>
            </div>
            <div class="sig">
                <div class="line"></div>
                <div class="name">[Nama Asesor]</div>
                <div class="role">Asesor Kompetensi</div>
            </div>
        </div>

        <div class="qr-block">
            <div class="qr-placeholder">QR VALIDASI</div>
            <div>Scan untuk verifikasi keaslian</div>
        </div>

        <footer>
            Dicetak otomatis oleh sistem Trilogika Edutama &mdash; Valid tanpa tanda tangan basah. <br>
            Tanggal Terbit: [04 Januari 2025]
        </footer>
    </div>
</div>
</body>
</html>
