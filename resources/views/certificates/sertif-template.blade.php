<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  @if(!isset($is_pdf) || !$is_pdf)
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">
  @endif

  <title>Sertifikat</title>

  <style>
    @page { size: A4 portrait; margin: 0; }
    body {
        margin: 0;
        padding: 40px 0;
        background: #1F1F1F;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 40px;
        font-family: {{ isset($is_pdf) && $is_pdf ? "'DejaVu Serif', serif" : "'Merriweather', serif" }};
    }

    .page {
        width: 210mm;
        height: 297mm;
        @if(!isset($is_pdf) || !$is_pdf)
        background: url('{{ asset("image/certif/sertif-bg.png") }}') no-repeat center/cover;
        @else
        background: white;
        border: 1px solid #ddd;
        @endif
        position: relative;
        overflow: hidden;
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
        margin-bottom: 30px;

    }

    h1, h2, h3 {
    font-family: 'Times New Roman', Times, serif;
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

    /* HALAMAN BELAKANG CSS =======================================================================================================*/
    /* ====== BORDER PINGGIR ====== */
    .border-box {
        position: absolute;
        top: 10mm;
        left: 10mm;
        right: 10mm;
        bottom: 50px;
        border: 3px solid #444;
        border-bottom: none;
    }

    /* ====== TITLE ====== */
    .title-blk {
        text-align: center;
        font-size: 20px;
        font-weight: 700;
        margin-top: 100px;
        letter-spacing: 0.5px;
        margin-bottom: 30px;
    }

    .subtitle {
        text-align: left;
        font-size: 14px;
        margin-top: 5px;

    }

    /* ===== TABEL ===== */
    table {
        width: 85%;
        border-collapse: collapse;
        margin-top: 5mm;
        font-size: 12px;
    }

    table th, table td {
        border: 1px solid #000;
        padding: 4px 6px;
        vertical-align: top;
        height: 25px;
    }

    table th {
        text-align: center;
        font-weight: 700;
        background: #efefef;
        height: 40px;
    }


    .atas-blk {
      /* display: grid;
      grid-template-columns: 1fr 1fr; */
      width: 85%;
      font-size: 14px;
      line-height: 1.6;
      letter-spacing: 0.5px;

    }
    .col-atas-blk {
       float: left;
      width: 60%;
    }

    .bawah-blk {
      /* display: grid;
      grid-template-columns: 1fr 1fr; */
       width: 85%;

    }
    .col-kiri-blk {
      float: left;
      width: 20%;
      /* margin-left: 60px; */
    }

    .col-tengah-blk {
      float: left;
      width: 30%;
      /* margin-left: 60px; */
      margin-top: 135px;

    }
    .nama-sertif-blk {
        font-size: 16px;
        font-weight: 700;
      text-decoration: underline;
    }

    .col-kanan-blk {
      float: right;
      width: 35%;
      text-align: center;

    }

    .photo-box {
        width: 30mm;
        height: 40mm;
        border: 1px solid #000;
        text-align: center;
        font-size: 11px;
        margin-top: 20px;
        margin-left: 10px;
    }

    /* border bawah FIX depan */
      .bottom-border-dpn {
        width: 90%;
          position: absolute;
          bottom: 5mm;                /* jarak dari bawah */

          display: flex;
          align-items: center;
          z-index: 5;
      }

      .bottom-border-dpn .line {
          flex: 1;
          height: 3px;
          background: #444;
      }

      .bottom-border-dpn .ornament {
          height: 65px; /* sesuaikan */
          /* margin: 0 5mm; */
      }

    /* bottom border */

      /* border bawah FIX */
      .bottom-border {
        width: 90%;
          position: absolute;
          bottom: 5mm;                /* jarak dari bawah */

          display: flex;
          align-items: center;
          z-index: 5;
      }

      .bottom-border .line {
          flex: 1;
          height: 3px;
          background: #444;
      }

      .bottom-border .ornament {
          height: 65px; /* sesuaikan */
          /* margin: 0 5mm; */
      }


    /* END BELAKANG CSS ================== */
    @media print {
        body {
            background: none;
            padding: 0;
        }
        .page {
            box-shadow: none;
            page-break-after: always;
        }
    }

  </style>

</head>

<body>
  {{-- HALAMAN DEPAN --}}
  <div class="page">

      <div class="content">

          <img src="{{ isset($is_pdf) && $is_pdf ? $logo_path : asset('image/lpkk.png') }}" class="logo">

          <h2 class="title">SERTIFIKAT PELATIHAN</h2>

          <div class="sertif-no">{{ $esertif->no_sertifikat }}</div>

          <p>Dengan ini menyatakan bahwa,</p>

          <div class="name">{{ strtoupper($esertif->peserta->nama) }}</div>

          <p>
              Telah mengikuti Pelatihan Berbasis Kompetensi<br>
              pada Kejuruan,
          </p>

          <div class="program"><strong>{{ $esertif->program->title }}</strong></div>

          <p>Dengan Hasil,</p>

          <div class="hasil">{{ $hasil }}</div>

          <p>
              Sehingga kepadanya diberikan Gelar Non - Akademik<br>
              <strong class="jenis-sertif">{{ $gelar_non_akademik }}</strong><br>
              beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut
          </p>

          <div class="tanggal">Yogyakarta, {{ \Carbon\Carbon::parse($esertif->tanggal_terbit)->translatedFormat('d F Y') }}</div>
          <div class="lembaga">{{ $lembaga }}</div>



          <div class="bottom-side">
            <div class="lalpk-side"><img src="{{ isset($is_pdf) && $is_pdf ? $lalpk_path : asset('image/certif/lalpk-akre.png') }}" class="lalpk-img"></div>
            <div class="sign-side">
              <img src="{{ isset($is_pdf) && $is_pdf ? $ttd_path : asset('image/certif/ttd.png') }}" class="sign-ttd">
              <div class="sign">{{ $direktur_nama }}</div>
              <div class="sign-sit">Direktur Utama</div></div>
            <div class="qr-side"><img src="{{ isset($is_pdf) && $is_pdf ? $qr_path : asset('storage/' . $esertif->qr_code_path) }}" class="qr-img"></div>
          </div>

        </div>

            <div class="bottom-border-dpn">
              <div class="line"></div>

              <img src="{{ isset($is_pdf) && $is_pdf ? $ornamen_path : asset('image/certif/ornamen.png') }}" class="ornament">

              <div class="line"></div>

            </div>
        {{-- <img src="{{ asset('image/certif/bottom-line.png') }}" class="bot-line"></div> --}}

      </div>
  </div>


  {{-- HALAMAN BELAKANG ================================================================================================================== --}}
  <div class="page">

    <div class="border-box"></div>

    <div class="title-blk">DAFTAR UNIT KOMPETENSI</div>

    <div class="atas-blk">
      <div class="col-atas-blk">Acuan : {{ $acuan_skkni }} <br>
      Durasi : {{ \Carbon\Carbon::parse($esertif->program->start_date)->translatedFormat('d') }} - {{ \Carbon\Carbon::parse($esertif->program->end_date)->translatedFormat('d F Y') }} ({{ $total_jpl }}JPL)
      </div>
      <div class="col-kanan-blk"></div>
    </div>



    <!-- TABEL STATIS -->
    <table>
        <thead>
            <tr>
                <th style="width:10mm;">NO</th>
                <th style="width:40mm;">KODE UNIT <br>KOMPETENSI</th>
                <th>JUDUL UNIT KOMPETENSI</th>
                <th style="width:12mm;">(DURASI)<br>JPL</th>
            </tr>
        </thead>

        <tbody>
            @foreach($unit_kompetensis as $index => $unit)
            <tr>
                <td style="text-align:center;">{{ $index + 1 }}</td>
                <td>{{ $unit->kode }}</td>
                <td>{{ $unit->judul }}</td>
                <td style="text-align:center;">8</td>
            </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="3" style="text-align:center;font-weight:700;">TOTAL</td>
                <td style="text-align:center;font-weight:700;">{{ $total_jpl }}</td>
            </tr>
        </tfoot>
    </table>
    <br>



    <div class="bawah-blk">
      <div class="col-kiri-blk">
          <div class="photo-box">
            Pas Foto<br>3x4
        </div>

      </div>
      <div class="col-tengah-blk">
          <div class="nama-sertif-blk">{{ $esertif->peserta->nama }}</div>
        <div class="">Tanda Tangan Pemilik</div>
      </div>
        <div class="col-kanan-blk">
            <div class="tanggal-blk">Yogyakarta, {{ \Carbon\Carbon::parse($esertif->tanggal_terbit)->translatedFormat('d F Y') }}</div>
            <img src="{{ isset($is_pdf) && $is_pdf ? $ttd_path : asset('image/certif/ttd.png') }}" class="sign-ttd">
                <div class="sign">{{ $direktur_nama }}</div>
                <div class="sign-sit-blk">Direktur Utama</div>
        </div>
      </div>

    <div class="bottom-border">
      <div class="line"></div>

      <img src="{{ isset($is_pdf) && $is_pdf ? $ornamen_path : asset('image/certif/ornamen.png') }}" class="ornament">

      <div class="line"></div>
    </div>

    {{-- <div class="signature-section">

        <div class="sign-box">
          <div class="photo-box">
              Pas Foto<br>3x4
          </div>
            <div class="sign-line"></div>
            <strong>Tanda tangan Pemilik</strong>
        </div>

        <div class="sign-box">

            <div class="date">
                Yogyakarta, 7 Oktober 2025
            </div>
            <img src="{{ asset('image/certif/ttd.png') }}" class="sign-ttd"><br>
            <strong style="text-decoration: underline;">Fawwaz Chaidir, S.Psi.</strong><br>
            <small>Direktur Utama</small>
        </div>

    </div> --}}


</div>

  </div>


</body>
</html>
