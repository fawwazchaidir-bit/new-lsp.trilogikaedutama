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
                <div class="logo-container">
                    <img src="{{ asset('newfront/assets/img/logo.png') }}" alt="Logo Trilogika" style="max-height:60px; margin-bottom:10px;">
                </div>

                <h2 class="main-header">SERTIFIKAT PELATIHAN</h2>

                <div style="font-size: 24px; font-style: italic; color: #333; margin: 15px 0;">X</div>

                <div style="font-size: 14px; color: #555; margin-bottom: 20px;">Dengan ini menyatakan bahwa,</div>

                <div style="font-size: 24px; font-weight: bold; color: #000; margin-bottom: 10px;">X</div>

                <div class="cert-number">Nomor: [Nomor Sertifikat]/BL/2023</div>
            </div>


            <div class="middle-content">
                <div style="font-size: 16px; line-height: 1.8; margin-bottom: 25px;">
                    Telah mengikuti Pelatihan Berbasis Kompetensi<br>
                    pada Kejuruan,
                </div>

                <div style="font-size: 20px; font-weight: bold; font-style: italic; margin-bottom: 25px;">
                    Training of Trainers Metodologi Pelatihan<br>
                    KKNI Level 4 - "Instruktur"
                </div>

                <div style="font-size: 16px; margin-bottom: 25px;">
                    Dengan Hasil,
                </div>

                <div style="font-size: 28px; font-weight: bold; letter-spacing: 4px; margin-bottom: 30px;">
                    KOMPETEN
                </div>

                <div style="font-size: 15px; line-height: 1.7; max-width: 90%; margin: 0 auto;">
                    Sehingga kepadanya diberikan Gelar Non - Akademik<br>
                    <strong>Certified Professional Trainer (CPT)</strong><br>
                    beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut
                </div>
            </div>


            <div class="footer">
                <div style="position: absolute; bottom: 20mm; left: 20mm;">
                    <div style="width: 80px; height: 80px; border: 2px solid #333; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #666;">
                        <div style="text-align: center;">
                            <div style="font-weight: bold; margin-bottom: 3px;">TERAKREDITASI</div>
                            <div style="font-size: 9px;">LEMBAGA AKREDITASI</div>
                            <div style="font-size: 9px;">LEMBAGA PELATIHAN KERJA</div>
                            <div style="margin-top: 5px; width: 60px; height: 60px; background: #f0f0f0; margin: 5px auto;">QR</div>
                        </div>
                    </div>
                </div>

                <div class="location-date">Yogyakarta, 7 Oktober 2025</div>
                <div class="institute-name">Trilogika Edutama Training Institute</div>
                
                <div style="margin: 50px 0 10px;">
                    <div style="width: 200px; border-top: 2px solid #000; margin: 0 auto;"></div>
                </div>
                
                <div class="director-name">Fawwaz Chaidir, S.Psi.</div>
                <div class="director-title">Direktur Utama</div>

                <div style="margin-top: 15px; text-align: center;">
                    <div style="display: inline-block; width: 60px; height: 2px; background: #b30000; margin: 0 5px;"></div>
                    <div style="display: inline-block; width: 12px; height: 12px; border: 2px solid #b30000; transform: rotate(45deg); margin: 0 5px;"></div>
                    <div style="display: inline-block; width: 60px; height: 2px; background: #b30000; margin: 0 5px;"></div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>