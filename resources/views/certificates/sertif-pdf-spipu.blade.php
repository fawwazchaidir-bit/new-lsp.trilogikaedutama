<style type="text/css">

/* coba start */

/* coba end */

</style>

<page 
    backimg="{{ public_path('image/certif/bg-sertifikat.png') }}" 
    backimgx="0" 
    backimgy="0" 
    backimgw="210mm" 
    backimgh="297mm"
    
>

    <table style="text-align: center; width: 90%;" align="center">
        <tr>
            <td style="width:100%"> <img src="{{ public_path('image/lpkk.png') }}" style="width:120px; margin-top:30px; margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td style="font-size:26px; font-weight:bold; text-transform:uppercase; height:60px; margin-top:30px; width:100%;">
            SERTIFIKAT PELATIHAN</td>
        </tr>
        <tr>
            <td style="font-size: 14px; height:20px; width:100%;">{{ $esertif->no_sertifikat }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; height:50px; width:100%;">Dengan ini menyatakan bahwa,</td>
        </tr>
        <tr>
            <td style="font-size:26px; font-weight:bold; height:80px; width:100%;">
            {{ $esertif->peserta->nama }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; height:50px; width:100%;">Telah mengikuti Pelatihan Berbasis Kompetensi<br>pada Kejuruan,</td>
        </tr>
        <tr>
            <td style="font-size:22px; font-weight:bold; height:60px; width:100%;">
            {{ $esertif->program->title }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; height:50px; width:100%;">Dengan Hasil,</td>
        </tr>
        <tr>
            <td style="font-size:20px; font-weight:bold; width:100%;">
            {{ $hasil }}<br>
            <span style="color:#484848; font-style:italic; font-size: 14px;">({{ $hasil_en }})</span>
            </td>
        </tr>
        @if(!empty($gelar_non_akademik))
        <tr>
            <td style="font-size: 14px; height:50px; width:100%;">Sehingga kepadanya diberikan Gelar Non - Akademik</td>
        </tr>
        <tr>
            <td style="font-size:16px; font-weight:bold; width:100%;">
                {{ $gelar_non_akademik }}
            </td>
        </tr>
        @endif
        <tr>
            <td style="font-size: 14px; height:50px; width:100%;">beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut</td>
        </tr>
        
    </table>
  
    <table align="center" style="margin-top: 30px; width: 90%;">
        <tr>
            <td align="center" style="width:25%;"></td>
            <td align="center" style="font-size:14px; height:20px; width:40%;">
            Yogyakarta, {{ \Carbon\Carbon::parse($esertif->tanggal_terbit)->translatedFormat('d F Y') }}
            </td>
            <td align="center" style="width:25%;"></td>
            
        </tr>
        <tr>
            <td align="center" style="width:25%;"></td>
            <td align="center" style="font-size:16px; font-weight:bold; width:40%;">
            {{ $lembaga }}</td>
            <td align="center" style="width:25%;"></td>
            
        </tr>
        <tr>
            <td align="left" style="width:25%;">
                <img src="{{ public_path('image/certif/lalpk-akre.png') }}" style="width: 120px; height:120px;">
            </td>

            <td align="center" style="width:40%;">
            <img src="{{ $qr_code_base64 ?? imgBase64('storage/' . $esertif->qr_code_path) }}" 
                 style="width:90px; height:90px;">
            </td>
            <td style="width:25%;">
            </td>
        </tr>
        <tr>
            <td></td>
            <td align="center" style="font-size:16px; font-weight:bold; text-decoration: underline;">
                Fawwaz Chaidir, S.Psi.</td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td align="center" style="font-size:16px;" >Direktur Utama</td>
            <td></td>
        </tr>
    </table>
</page>


<page 
    backimg="{{ public_path('image/certif/bg-sertifikat-back.png') }}" 
    backimgx="0" 
    backimgy="0" 
    backimgw="210mm" 
    backimgh="297mm"
    
>

    <table align="center" style="margin-top: 15mm; width: 90%;">
            <tr>
                <td style="text-align:center; font-size:20px; font-weight:bold; width:100%;">
            DAFTAR UNIT KOMPETENSI</td>
            </tr>
    </table>
    <br>

    <table style="width: 90%" align="center">
        <tr>
            <td align="left" style="width: 60%">Acuan: {{ $acuan_skkni }}</td>
            <td style="width: 40%"></td>
        </tr>
    </table>

    <table style="width: 90%" align="center">
        <tr>
            <td align="left" style="width: 60%">Durasi:
            {{ \Carbon\Carbon::parse($esertif->program->start_date)->translatedFormat('d') }} -
            {{ \Carbon\Carbon::parse($esertif->program->end_date)->translatedFormat('d F Y') }}
            ({{ $total_jpl }} JPL)
            </td>
            <td align="right" style="width: 40%"></td>
        </tr>
    </table>
    <br>

    <table style="text-align: center; width: 90%; border: solid 1px #0e0e0e; border-collapse: collapse" align="center">
        <thead>
        <tr>
            <th style="width: 5%; height: 30px; border: solid 1px #0e0e0e; background: #ededed"><strong>NO</strong></th>
            <th style="width: 25%; border: solid 1px #0e0e0e; background: #ededed"><strong>KODE UNIT</strong></th>
            <th style="width: 60%; border: solid 1px #0e0e0e; background: #ededed"><strong>JUDUL UNIT KOMPETENSI</strong></th>
            <th style="width: 10%; border: solid 1px #0e0e0e; background: #ededed"><strong>JPL</strong></th>
        </tr>
        </thead>
        <tbody>

        @foreach ($unit_kompetensis as $i => $unit)
                <tr>
                    <td align="center" style="width: 5%; border: solid 1px #0e0e0e">{{ $i + 1 }}</td>
                    <td width="20mm" style="width: 25%; border: solid 1px #0e0e0e">{{ $unit->kode }}</td>
                    <td align="left" style="width: 60%; border: solid 1px #0e0e0e; padding-left: 5px;padding-right: 5px">{{ $unit->judul }}</td>
                    <td align="center" style="width: 10%; border: solid 1px #0e0e0e">2</td>
                </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <th colspan="3" align="center" style="height: 20px; border: solid 1px #0e0e0e; background: #ededed"><strong>TOTAL</strong></th>
            <th align="center" style="border: solid 1px #0e0e0e; background: #ededed"><strong>{{ $total_jpl }}</strong></th>
        </tr>
        </tfoot>
        
    </table>
    <br>
    <table style="width: 90%; margin-top:13mm;" align="center">
            <tr>
                <td align="left" style="width: 20%">
                    <div style="text-align: center; vertical-align: middle; width:28mm; height:38mm;  border:1px solid #000; font-size:11px;">
                Pas Foto<br>3x4
                    </div>
                </td>
                <td align="left" style="width:40%; font-weight:bold; text-decoration:underline; vertical-align: bottom;">
                    {{ $esertif->peserta->nama }} <br>
                </td>
                <td style="width:40%;"></td>
            </tr>
            <tr>
                <td align="left" style="width: 20%"></td>
                <td align="left" style="width: 40%;">Tanda Tangan Pemilik</td>
                <td style="width: 40%"></td>
            </tr>
    </table>


</page>

{{-- coba start --}}
