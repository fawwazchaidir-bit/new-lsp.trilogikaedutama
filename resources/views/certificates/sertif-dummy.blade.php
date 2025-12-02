<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">

  <title>Sertifikat - NAMA</title>

  <style>
    @page { size: A4 portrait; margin: 0; }
    body {
        margin: 0;
        padding: 0;
        background: #1F1F1F;
        display: flex;
        justify-content: center;      /* tetap center secara horizontal */
        align-items: flex-start;       /* biar tidak terpotong saat zoom */
        min-height: 100vh;             /* diganti dari height */
        padding-top: 60px;             /* beri jarak sedikit */
        padding-bottom: 30px; 
        font-family: 'Merriweather', serif;
        /* font-family: 'Poppins', sans-serif; */
    }

    .sertif-wrapper {
        width: 210mm;
        height: 297mm;
        background: url('{{ asset("image/certif/sertif-bg.png") }}') no-repeat center/cover;
        /* background: white; */
        /* box-shadow: 0 0 30px rgba(0,0,0,0.4); */
        position: relative;
        overflow: hidden;
        /* utak-atik */
        display: flex;
        flex-direction: column;
        align-items: center;

    }

    .content {
        position: relative;
        z-index: 2;
        padding: 45px;
        text-align: center;
    }

    .logo {
        width: 125px;
        /* margin-bottom: 10px; */
        /* padding-top: 0px;  */
    }

    /* teks */
    .title {
        font-size: 28px;
        font-weight: 700;
        text-transform: uppercase;
       
    }

    .sertif-no {
        font-size: 12px;
        font-weight: 300;
        margin-bottom: 40px;
        
    }

    h1, h2, h3 {
    font-family: 'Merriweather', serif;
    font-weight: 700; /* bold */
    }

    p {
    font-weight: 300; /* lighter */
    line-height: 1.6;
    }

    .text {
        font-size: 16px;
        font-weight: 300;
    }

    .name {
    font-weight: 900; /* black */
    font-size: 28px;
    margin-bottom: 25px;
    margin-top: 25px;
    }

    .program {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 25px;
    margin-top: 25px;
    }

    .hasil {
      font-size: 24px;
      font-weight: 900;
      margin-bottom: 25px;
    margin-top: 25px;
    }

    .jenis-sertif {
      font-size: 16px;
      font-weight: 900;
      
    }

    .tanggal {
      font-size: 16px;
      font-weight: 300;
      margin-top: 45px;
      padding-bottom: 5px;
      /* line-height: 1.6; */
    }

    .lembaga{
      font-size: 18px;
      font-weight: 900;
      /* padding-bottom: 50px; */
    }

    .sign-ttd {
      width: 200px;
    }

    .sign {
      font-size: 16px;
      font-weight: 900;
      text-decoration: underline;
    }

    .sign-sit {
      font-size: 16px;
      font-weight: 900;
      margin-top: 5px;
    }

    .bottom-side {
      width: 100%;
      /* display: flex; */
      display: grid;
      grid-template-columns: 1fr 1fr 1fr; /* 3 kolom dengan lebar yang sama */
      /* justify-content: center; */
      /* margin-left: -10px; */
    }

    .lalpk-side {
      margin-top: 12px;
      /* flex: 1;
      width: 20%;
      padding: 15px; */
      
    }

    .lalpk-img {
      width: 100px;
      margin-top: 40px;
    }
    
    .sign-side {
      /* width: 60%; */
      padding: 15px;
    }

    .qr-side {
     
    }

    .qr-img {
      width: 100px;
      margin-top: 50px;
    }

    .bot-line {
      height: 65px;
      margin-top: -50px;
    }

  </style>

</head>

<body>

  <div class="sertif-wrapper">

      <div class="content">

          <img src="{{ asset('image/lpkk.png') }}" class="logo">

          <h2 class="title">SERTIFIKAT PELATIHAN</h2>

          <div class="sertif-no">TE-KKNI4/1976/1225</div>

          <p>Dengan ini menyatakan bahwa,</p>

          <div class="name">AHMAD ARIEF HARWOKO</div>

          <p>
              Telah mengikuti Pelatihan Berbasis Kompetensi<br>
              pada Kejuruan,
          </p>

          <div class="program"><strong>Training of Trainers Metodologi Pelatihan<br>
          KKNI Level 4 - “Instruktur”</strong></div>

          <p>Dengan Hasil,</p>

          <div class="hasil">KOMPETEN</div>

          <p>
              Sehingga kepadanya diberikan Gelar Non - Akademik<br>
              <strong class="jenis-sertif">Certified Professional Trainer (CPT)</strong><br>
              beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut
          </p>

          <div class="tanggal">Yogyakarta, 7 Oktober 2025</div>
          <div class="lembaga">Trilogika Edutama Training Institute</div>

          

          <div class="bottom-side">
            <div class="lalpk-side"><img src="{{ asset('image/certif/lalpk-akre.png') }}" class="lalpk-img"></div>
            <div class="sign-side">
              <img src="{{ asset('image/certif/ttd.png') }}" class="sign-ttd">
              <div class="sign">Fawwaz Chaidir, S.Psi.</div>
              <div class="sign-sit">Direktur Utama</div></div>
            <div class="qr-side"><img src="{{ asset('image/certif/qr.png') }}" class="qr-img"></div>
          </div>
         
      </div><img src="{{ asset('image/certif/bottom-line.png') }}" class="bot-line"></div>

      </div>
  </div>

</body>
</html>
