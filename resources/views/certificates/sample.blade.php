<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Pelatihan</title>
    <style>
        @page { size: A4; margin: 0; }
        body { 
            font-family: Arial, sans-serif;
            margin: 0; 
            padding: 0; 
            color: #000; 
            background: #f5f5f5;
        }
        .page-wrapper { 
            width: 210mm; 
            height: 297mm; 
            position: relative; 
            background: #fff; 
            margin: 0 auto;
            box-sizing: border-box;
            padding: 0;
        }
        
        .border-frame { 
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            padding: 15mm 20mm 10mm 20mm;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .top-content {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-container {
            margin-bottom: 15px;
        }

        .main-header {
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #000;
            margin: 15px 0 35px 0;
        }

        .divider-x {
            font-size: 13px;
            color: #000;
            margin: 50px 0;
        }

        .intro-text {
            font-size: 15px;
            color: #000;
            margin-bottom: 20px;
        }

        .recipient-name {
            font-size: 18px;
            font-weight: bold;
            color: #000;
            margin: 50px 0;
        }

        .middle-content {
            text-align: center;
            margin: 25px 0;
        }

        .training-text {
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .training-title {
            font-size: 18px;
            font-weight: bold;
            font-style: italic;
            margin: 20px 0;
            line-height: 1.5;
        }

        .result-text {
            font-size: 15px;
            margin: 20px 0 10px;
        }

        .kompeten {
            font-size: 18px;
            font-weight: bold;
            margin: 15px 0 25px;
        }

        .credential-text {
            font-size: 16px;
            line-height: 1.7;
            margin: 20px auto;
            max-width: 85%;
        }

        .footer {
            text-align: center;
            position: relative;
            margin-top: auto;
        }

        .accreditation-box {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100px;
            text-align: center;
        }

        .accreditation-badge {
            width: 80px;
            margin: 0 auto 5px;
        }

        .qr-code {
            width: 80px;
            height: 80px;
            border: 1px solid #000;
            margin: 5px auto;
            background: #f0f0f0;
        }

        .location-date {
            font-size: 15px;
            margin-bottom: 10px;
        }

        .institute-name {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 60px;
        }

        .signature-line {
            width: 280px;
            border-top: 2px solid #000;
            margin: 0 auto 10px;
        }

        .director-name {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }

        .director-title {
            font-size: 15px;
        }

        .decorative-line {
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .line-left, .line-right {
            width: 80px;
            height: 2px;
            background: #000;
        }

        .diamond {
            width: 15px;
            height: 15px;
            border: 2px solid #000;
            transform: rotate(45deg);
            margin: 0 10px;
        }

        @media print {
            body { background: #fff; }
            .page-wrapper { box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="page-wrapper">
        <div class="border-frame">
            
            <div class="top-content">
                <div class="logo-container">
                    <img src="{{ asset('newfront/assets/img/logo.png') }}" alt="Logo Trilogika" style="max-height:80px;">
                </div>

                <h1 class="main-header">SERTIFIKAT PELATIHAN</h1>
                <div class="divider-x">[Nomor Sertifikat]</div>
                <div class="intro-text">Dengan ini menyatakan bahwa,</div>
                <div class="recipient-name">[Nama Peserta]</div>
            </div>

            <div class="middle-content">
                <div class="training-text">
                    Telah mengikuti Pelatihan Berbasis Kompetensi<br>
                    pada Kejuruan,
                </div>

                <div class="training-title">
                    <em>Training of Trainers</em> Metodologi Pelatihan<br>
                    KKNI Level 4 - "Instruktur"
                </div>

                <div class="result-text">Dengan Hasil,</div>

                <div class="kompeten">KOMPETEN</div>

                <div class="credential-text">
                    Sehingga kepadanya diberikan Gelar Non - Akademik<br>
                    <strong>Certified Professional Trainer (CPT)</strong><br>
                    beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut
                </div>
            </div>

            <div class="footer">
                <div class="accreditation-box">
                    <img src="{{ asset('newfront/assets/img/logo.png') }}" alt="Akreditasi" class="accreditation-badge">
                    <div style="font-size: 9px; font-weight: bold; margin: 3px 0;">TERAKREDITASI</div>
                    <div style="font-size: 7px; line-height: 1.2;">LEMBAGA AKREDITASI<br>LEMBAGA PELATIHAN KERJA</div>
                    <div class="qr-code"></div>
                </div>

                <div class="location-date">Yogyakarta, 7 Oktober 2025</div>
                <div class="institute-name">Trilogika Edutama Training Institute</div>
                
                <div class="signature-line"></div>
                
                <div class="director-name">Fawwaz Chaidir, S.Psi.</div>
                <div class="director-title">Direktur Utama</div>

                <div class="decorative-line">
                    <div class="line-left"></div>
                    <div class="diamond"></div>
                    <div class="line-right"></div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>