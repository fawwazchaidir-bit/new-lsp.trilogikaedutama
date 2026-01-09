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
            <td style="width:100%"> <img src="{{ public_path('image/lpkk.png') }}" class="logo" style="width:120px; margin-top:30px; margin-bottom:10px;"></td>
        </tr>
        <tr>
            <td style="font-size:26px; font-weight:bold; text-transform:uppercase; margin-top:30px; width:100%;">
            SERTIFIKAT KOMPETENSI</td>
            
        </tr>
        <tr>
            <td style="color:#484848; font-size:20px; font-style:italic; font-weight:bold; text-transform:uppercase; padding-bottom:10px; margin-top:1px; width:100%;">
            CERTIFICATE OF COMPETENCY</td>
        </tr>
        
        <tr>
            <td style="font-size:14px; height:22px; width:100%; font-weight:bold; padding-bottom:10px;">
                @if($esertif->status === 'draft')
                    <span style="color:#999; font-style:italic;">
                        NOMOR SERTIFIKAT BELUM TERBIT
                    </span>
                @else
                    {{ $esertif->no_sertifikat }}
                @endif
            </td>
        </tr>
        <tr>
            <td style="font-size: 14px; width:100%;">Dengan ini menyatakan bahwa,</td>
        </tr>
        <tr>
            <td style="color:#484848; font-size:14px; font-style:italic; width:100%;">this is to certify that,</td>
        </tr>
        <tr>
            <td style="font-size:26px; font-weight:bold; height:80px; width:100%;">
            {{ $esertif->peserta->nama }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; width:100%;">Telah dinyatakan Kompeten pada bidang,</td>
        </tr>
        <tr>
            <td style="color:#484848; font-style:italic; padding-bottom:10px; font-size: 14px; width:100%;">has been declared Competent in the field of,</td>
        </tr>
        <tr>
            <td style="font-size:22px; font-weight:bold; height:60px; padding-bottom:10px; width:100%;">
            {{ $esertif->program->title }}</td>
        </tr>
        <tr>
            <td style="font-size: 14px; width:100%;">Dengan Kualifikasi / Kompetensi,</td>
        </tr>
        <tr>
            <td style="color:#484848; font-style:italic; padding-bottom:10px; font-size: 14px; width:100%;">With Qualification / Competency,</td>
        </tr>
        <tr>
            <td style="font-size:20px; padding-bottom:10px; font-weight:bold; width:100%;">
            {{ $hasil }}<br>
            <span style="color:#484848; font-style:italic; font-size: 14px;">({{ $hasil_en }})</span>
            </td>
        </tr>
        
        @if(!empty($gelar_non_akademik))
            <tr>
                <td style="font-size: 14px; width:100%;">
                    Sehingga kepadanya diberikan Gelar Non - Akademik
                </td>
            </tr>
            <tr>
                <td style="color:#484848; font-style:italic; padding-bottom:10px; font-size: 14px; width:100%;">
                    So he was given a Non-Academic Degree
                </td>
            </tr>
            <tr>
                <td style="font-size:16px; padding-bottom:10px; font-weight:bold; width:100%;">
                    {{ $gelar_non_akademik }}
                </td>
            </tr>
            <tr>
                <td style="font-size: 14px; width:100%;">
                    beserta hak dan kewajiban yang melekat pada Sertifikat Kompetensi tersebut
                </td>
            </tr>
            <tr>
                <td style="color:#484848; font-style:italic; padding-bottom:10px; font-size: 14px; width:100%;">
                    along with the rights and obligations attached to the Competency Certificate
                </td>
            </tr>
        @endif

        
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
            <td align="center" style="font-size:16px;" >Direktur Utama / <a style="color:#484848; font-style:italic; text-decoration: none;">President Director</a></td>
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
            Daftar Unit Kompetensi</td>
            </tr>
            <tr>
                <td style="color:#484848; font-style:italic; text-align:center; font-size:16px; font-weight:bold; width:100%;">
            List of Unit(s) of Competency</td>
            </tr>
    </table>
    <br>

    <table style="font-size:12px; width: 85%" align="center">
        <tr>
            <td align="left" style="width: 60%; text-decoration: none;">Acuan / <a style="color:#484848; font-style:italic; text-decoration: none;">Reference</a> : {{ $acuan_skkni }}</td>
            <td style="width: 40%"></td>
        </tr>
    </table>

    <table style="font-size:12px; width: 85%" align="center">
        <tr>
            <td align="left" style="width: 60%; text-decoration: none;">Durasi / <a style="color:#484848; font-style:italic; text-decoration: none;">Duration</a> :
            {{ \Carbon\Carbon::parse($esertif->program->start_date)->translatedFormat('d') }} -
            {{ \Carbon\Carbon::parse($esertif->program->end_date)->translatedFormat('d F Y') }}
            ({{ $total_jpl }} JPL)
            </td>
            <td align="right" style="width: 40%"></td>
        </tr>
    </table>
    <br>

    <table style="text-align: center; width: 85%; border: solid 1px #0e0e0e; border-collapse: collapse" align="center">
        <thead>
        <tr>
            <th style="font-size:12px; width: 5%; height: 30px; border: solid 1px #0e0e0e; background: #ededed"><strong>No</strong></th>
            <th style="font-size:12px; width: 25%; border: solid 1px #0e0e0e; background: #ededed"><strong>Kode Unit</strong><br><a style="color:#484848; font-style:italic; text-decoration: none;">Unit Code</a></th>
            <th style="font-size:12px; width: 60%; border: solid 1px #0e0e0e; background: #ededed"><strong>Judul Unit Kompetensi</strong><br><a style="color:#484848; font-style:italic; text-decoration: none;">Title of Competency Unit</a></th>
            <th style="font-size:12px; width: 10%; border: solid 1px #0e0e0e; background: #ededed"><strong>JPL</strong></th>
        </tr>
        </thead>
        <tbody>

        @foreach ($unit_kompetensis as $i => $unit)
                <tr>
                    <td align="center" style="font-size:10px; width: 5%; border: solid 1px #0e0e0e">{{ $i + 1 }}</td>
                    <td width="20mm" style="font-size:10px; width: 25%; border: solid 1px #0e0e0e">{{ $unit->kode }}</td>
                    <td align="left" style="font-size:10px; width: 60%; border: solid 1px #0e0e0e; padding-left: 5px;padding-right: 5px">{{ $unit->judul }}<br><a style="color:#484848; font-style:italic; text-decoration: none;" >({{ $unit->judul_en }})</a></td>
                    <td align="center" style="font-size:10px; width: 10%; border: solid 1px #0e0e0e">{{ $unit->jpl }}</td>
                </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <th colspan="3" align="center" style="font-size:12px; height: 20px; border: solid 1px #0e0e0e; background: #ededed"><strong>TOTAL</strong></th>
            <th align="center" style="font-size:12px; border: solid 1px #0e0e0e; background: #ededed"><strong>{{ $total_jpl }}</strong></th>
        </tr>
        </tfoot>
        
    </table>
    <br>
    <table style="font-size:14px; width: 85%; margin-top:10mm;" align="center">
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
                <td align="left" style="width: 40%;">Tanda Tangan Pemilik<br><a style="color:#484848; font-style:italic; text-decoration: none;">Signature of Holder</a></td>

                <td style="width: 40%"></td>
            </tr>
    </table>


</page>

