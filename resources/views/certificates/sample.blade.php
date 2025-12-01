<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Pelatihan</title>
    <style>
        @page { size: A4; margin: 0; }
        body { 
            font-family: 'Times New Roman', serif;
            margin: 0; 
            padding: 0; 
            color: #222; 
            background: #f0f0f0;
        }
        .page-wrapper { 
            width: 210mm; 
            height: 297mm; 
            position: relative; 
            background: #fff; 
            margin: 0 auto;
            box-sizing: border-box;
            padding: 20mm;
        }
        
        .border-frame { 
            width: 100%;
            height: 100%;
            border: 4px double #b30000; 
            border-radius: 8px; 
            box-sizing: border-box;
            padding: 10mm 15mm; /* Padding kiri kanan sedikit diperlebar */
            display: flex;
            flex-direction: column;
            /* Menggunakan space-between agar header dan footer terpisah rapi */
            justify-content: space-between; 
            align-items: center;
            text-align: center;
        }

        /* --- Bagian Atas (Header Content) --- */
        .top-content {
            width: 100%;
            text-align: center;
        }

        .cert-number {
            font-size: 14px;
            font-family: Arial, sans-serif;
            color: #555;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        /* Style untuk Logo Baru */
        .logo-container {
            margin-bottom: 10px;
        }
        .cert-logo {
            max-height: 80px; /* Atur ketinggian maksimum logo */
            width: auto;
            display: block;
            margin: 0 auto;
        }

        /* Style untuk Header Baru "SERTIFIKAT PELATIHAN" */
        .main-header {
            font-family: Arial, sans-serif;
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #333;
            margin: 0 0 30px 0; /* Jarak ke Nama Peserta */
        }

        .recipient-name {
            font-size: 34px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 2px solid #b30000; /* Garis bawah sedikit lebih tebal */
            display: inline-block;
            padding-bottom: 8px;
            margin-bottom: 35px;
            color: #000;
            min-width: 320px;
        }

        /* --- Bagian Tengah (Isi Utama) --- */
        .middle-content {
             width: 100%;
             text-align: center;
             flex-grow: 1; /* Mengisi ruang tengah yang tersedia */
             display: flex;
             flex-direction: column;
             justify-content: center;
        }

        .cert-title {
            font-size: 28px;
            font-weight: bold;
            color: #b30000;
            margin: 0 0 20px 0;
            text-transform: uppercase;
        }

        .result-block {
            margin-bottom: 30px;
        }

        .result-label {
            font-size: 16px;
            margin-bottom: 5px;
            color: #444;
            font-style: italic;
        }

        .result-value {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #000;
        }

        .description {
            font-size: 16px;
            line-height: 1.6;
            max-width: 85%;
            margin: 0 auto;
        }

        /* --- Bagian Bawah (Footer / Tanda Tangan) --- */
        .footer {
            width: 100%;
            margin-top: 30px;
        }

        .location-date {
            font-size: 16px;
            margin-bottom: 8px;
            font-family: Arial, sans-serif;
        }

        .institute-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 60px; /* Ruang lebih besar untuk tanda tangan basah/stempel */
            color: #333;
        }

        .director-name {
            font-size: 18px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }

        .director-title {
            font-size: 16px;
            font-weight: normal;
            font-family: Arial, sans-serif;
        }

    </style>
</head>
<body>

    <div class="page-wrapper">
        <div class="border-frame">
            
            <div class="top-content">
                <div class="cert-number">Nomor: [Nomor Sertifikat]/BL/2023</div>

                <div class="logo-container">
                    <img src="{{ asset('newfront/assets/img/logo.png') }}" alt="Logo Trilogika" style="max-height:60px; margin-bottom:10px;">
                </div>

                <h2 class="main-header">SERTIFIKAT PELATIHAN</h2>

                <div class="recipient-name">[NAMA PESERTA]</div>
            </div>


            <div class="middle-content">
                <h1 class="cert-title">[JUDUL PELATIHAN / KOMPETENSI]</h1>

                <div class="result-block">
                    <div class="result-label">Dengan Hasil</div>
                    <div class="result-value">KOMPETEN</div>
                </div>

                <div class="description">
                    Sehingga kepadanya diberikan Gelar Non-Akademik <strong>[Sebutan Gelar/Sertifikat]</strong> beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut sesuai dengan peraturan yang berlaku.
                </div>
            </div>


            <div class="footer">
                <div class="location-date">[Tempat], [Tanggal Bulan Tahun]</div>
                <div class="institute-name">Trilogika Edutama Training Institute</div>
                
                <div class="director-name">Fawwaz Chaidir, S.Psi.</div>
                <div class="director-title">Direktur Utama</div>
            </div>

        </div>
    </div>

</body>
</html>