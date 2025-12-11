<style type="text/css">

table {

}

table td {
    text-align: center;
    /* border:solid 1px #000000; */
}

table.kompetensi
{
    table-layout: fixed;
    border-collapse:collapse; 
    font-size:12px;
}


table.kompetensi th
{
    border:solid 1px #000000;
    padding: 5px;
    
    text-align:center;
    height:10px;
}

table.kompetensi td
{
    border:solid 1px #000000;
    padding: 5px;
    
    
}


</style>

<page 
    backimg="{{ public_path('image/certif/bg-sertifikat.png') }}" 
    backimgx="0" 
    backimgy="0" 
    backimgw="210mm" 
    backimgh="297mm"
    
>

    <table align="center" style="">
        <tr>
            <td style=""> <img src="{{ public_path('image/lpkk.png') }}" style="width:120px; margin-top:30px; margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td style="font-size:28px; font-weight:bold; text-transform:uppercase; height:60px; margin-top:30px;">
            SERTIFIKAT PELATIHAN</td>
        </tr>
        <tr>
            <td style="font-size: 12px; height:20px;">{{ $esertif->no_sertifikat }}</td>
        </tr>
        <tr>
            <td style="font-size: 16px; height:50px;">Dengan ini menyatakan bahwa,</td>
        </tr>
        <tr>
            <td style="font-size:28px; font-weight:bold; height:80px;">
            {{ $esertif->peserta->nama }}</td>
        </tr>
        <tr>
            <td style="font-size: 16px; height:50px;">Telah mengikuti Pelatihan Berbasis Kompetensi<br>pada Kejuruan,</td>
        </tr>
        <tr>
            <td style="font-size:22px; font-weight:bold; height:60px; width:500px">
            {{ $esertif->program->title }}</td>
        </tr>
        <tr>
            <td style="font-size: 16px; height:50px;">Dengan Hasil,</td>
        </tr>
        <tr>
            <td style="font-size:22px; font-weight:bold;">
            {{ $hasil }}</td>
        </tr>
        <tr>
            <td style="font-size: 16px; height:50px;">Sehingga kepadanya diberikan Gelar Non - Akademik</td>
        </tr>
        <tr>
            <td style="font-size:16px; font-weight:bold;">
            {{ $gelar_non_akademik }}</td>
        </tr>
        <tr>
            <td style="font-size: 16px; height:50px;">beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut</td>
        </tr>
        <tr>
            <td style="height:20px;">
            Yogyakarta, {{ \Carbon\Carbon::parse($esertif->tanggal_terbit)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td style="font-weight:bold; ">
            {{ $lembaga }}</td>
        </tr>
    </table>
    <table class="foot-depan" align="center" style="">
        <tr>
            <td align="left" style="width:200px;">
                <img src="{{ public_path('image/certif/lalpk-akre.png') }}" style="width: 120px; height:120px;">
            </td>

            <td style="">
            <img src="{{ $qr_code_base64 ?? imgBase64('storage/' . $esertif->qr_code_path) }}" 
                 style="width:90px; height:90px;">
            </td>
            <td style="width:200px;">
            </td>
        </tr>
        <tr>
            <td></td>
            <td style="font-weight:bold; text-decoration: underline;">
                Fawwaz Chaidir, S.Psi.</td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td>Direktur Utama</td>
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
<div style="padding:5mm">
    <table align="center" style="margin-top: 30px;">
            <tr>
                <td style="text-align:center; font-size:20px; font-weight:bold;">
            DAFTAR UNIT KOMPETENSI</td>
            </tr>
    </table>
    <br>

    <table align="left" style="font-size:14px; margin-left:10mm;">
        <tr>
            <td >
            Acuan: {{ $acuan_skkni }}</td>
        </tr>
        <tr>
            <td align="left">Durasi:
            {{ \Carbon\Carbon::parse($esertif->program->start_date)->translatedFormat('d') }} -
            {{ \Carbon\Carbon::parse($esertif->program->end_date)->translatedFormat('d F Y') }}
            ({{ $total_jpl }} JPL)
            </td>
        </tr>
    </table>
    
    <br>

    <table align="left" class="kompetensi" style="margin-left: 10mm">
            <thead>
                <tr>
                    <th >NO</th>
                    <th >KODE UNIT</th>
                    <th >JUDUL UNIT KOMPETENSI</th>
                    <th >JPL</th>
                </tr>
            </thead>

            <tbody>
            @foreach ($unit_kompetensis as $i => $unit)
                <tr>
                    <td align="center" width="20mm">{{ $i + 1 }}</td>
                    <td width="20mm" >{{ $unit->kode }}</td>
                    <td align="left" width="20mm" >{{ $unit->judul }}</td>
                    <td align="center" width="20mm">8</td>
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

        <br>
        
    <table align="left" style="margin-left: 10mm; ">
            <tr>
                <td style="width:28mm; height:38mm; border:1px solid #000; text-align:center; font-size:11px; padding-top:8px;">
                Pas Foto<br>3x4
                </td>
                <td style="font-weight:bold; text-decoration:underline; vertical-align: bottom;  padding-left: 10px; ">
                    {{ $esertif->peserta->nama }} <br>
                </td>
            </tr>
            <tr>
                <td></td>
                <td align="left" style="padding-left: 10px;">Tanda Tangan Pemilik</td>
            </tr>
    </table>

    </div>

</page>
