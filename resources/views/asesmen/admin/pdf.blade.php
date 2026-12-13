<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>FR.APL.02. ASESMEN MANDIRI</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            line-height: 1.3;
            margin: 0;
            padding: 20px;
        }

        .font-bold {
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .w-full {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }

        th,
        td {
            border: 1px solid black;
            padding: 5px;
            vertical-align: top;
        }

        .no-border th,
        .no-border td {
            border: none !important;
        }

        .bg-light-orange {
            background-color: #EBAA7A;
        }

        .mb-2 {
            margin-bottom: 10px;
        }

        .mb-4 {
            margin-bottom: 20px;
        }

        /* Checkbox simulations */
        .checkbox-box {
            display: inline-block;
            width: 12px;
            height: 12px;
            border: 1px solid black;
            text-align: center;
            line-height: 12px;
            font-size: 10px;
            margin-right: 5px;
        }

        .signature-box {
            height: 60px;
        }
    </style>
</head>

<body>

    <h3 class="font-bold">FR.APL.02. ASESMEN MANDIRI</h3>

    <!-- Skema Info -->
    <table>
        <tr>
            <td rowspan="2" style="width: 25%">Skema Sertifikasi<br>(KKNI/Okupasi/Klaster)</td>
            <td style="width: 10%">Judul</td>
            <td style="width: 2%">:</td>
            <td class="font-bold">{{ $asesmen->schema->judul ?? $asesmen->schema->nama_skema ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td>Nomor</td>
            <td>:</td>
            <td class="font-bold">{{ $asesmen->schema->nomor ?? $asesmen->schema->kode_skema ?? 'N/A' }}</td>
        </tr>
    </table>

    <!-- Panduan -->
    <table>
        <tr>
            <th class="bg-light-orange text-left" style="text-align: left; padding: 8px;">PANDUAN ASESMEN MANDIRI</th>
        </tr>
        <tr>
            <td>
                <span class="font-bold">Instruksi:</span>
                <ul style="margin: 5px 0 5px 20px; padding: 0;">
                    <li>Baca setiap pertanyaan di kolom sebelah kiri</li>
                    <li>Beri tanda centang (v) pada kotak jika Anda yakin dapat melakukan tugas yang dijelaskan.</li>
                    <li>Isi kolom Bukti Pendukung di sebelah kanan dengan deskripsi bukti yang relevan dari Anda.</li>
                </ul>
            </td>
        </tr>
    </table>

    <!-- KUK Loop -->
    @foreach($asesmen->schema->unitKompetensis as $unitIndex => $unit)
    <table style="margin-top: 10px;">
        <tr>
            <td style="width: 15%" class="font-bold">Unit Kompetensi:</td>
            <td colspan="4" class="font-bold">{{ $unit->kode ?? $unit->kode_unit }} - {{ $unit->judul ?? $unit->judul_unit }}</td>
        </tr>
        <tr>
            <td colspan="2" class="font-bold">Dapatkah Saya ................?</td>
            <td style="width: 5%" class="text-center font-bold">K</td>
            <td style="width: 5%" class="text-center font-bold">BK</td>
            <td style="width: 20%" class="text-center font-bold">Bukti yang relevan</td>
        </tr>

        @foreach($unit->elemenKompetensis as $elemenIndex => $elemen)
        <tr>
            <td colspan="2" style="border-bottom: none;">
                <span class="font-bold">{{ $elemenIndex + 1 }}. Elemen: {{ $elemen->nama ?? $elemen->nama_elemen }}</span><br>
                <div style="margin-left: 20px;">• Kriteria Unjuk Kerja:</div>
            </td>
            <td style="width: 5%" class="text-center font-bold"></td>
            <td style="width: 5%" class="text-center font-bold"></td>
            <td style="width: 20%" class="text-center font-bold"></td>
        </tr>
        <tr>
            <td colspan="2" style="border-top: none; padding-left: 30px;">
                @foreach($elemen->kriteriaUnjukKerjas as $kukIndex => $kuk)
                <div style="margin-bottom: 5px;">{{ $elemenIndex + 1 }}.{{ $kukIndex + 1 }} {{ $kuk->deskripsi ?? $kuk->pernyataan }}</div>
                @endforeach
            </td>

            <td colspan="3" style="padding: 0; border-top: 1.1px solid #fff;">
                <table style="margin: 0; border: none;">
                    @foreach($elemen->kriteriaUnjukKerjas as $kukIndex => $kuk)
                    @php
                    $detail = $asesmen->detailKuks ? $asesmen->detailKuks->where('kriteria_unjuk_kerja_id', $kuk->id)->first() : null;
                    $isK = $detail && $detail->status_kompeten === 'K';
                    $isBK = $detail && $detail->status_kompeten === 'BK';
                    @endphp
                    <tr>
                        <td style="width: 5%; border: none; text-align: center; vertical-align: middle;">
                            <div class="checkbox-box">{{ $isK ? 'v' : '' }}</div>
                        </td>
                        <td
                            style="width: 5%; border: none; border-left: 1px solid #000; text-align: center; vertical-align: middle;">
                            <div class="checkbox-box">{{ $isBK ? 'v' : '' }}</div>
                        </td>
                        <td style="width: 20%; border: none; border-left: 1px solid #000; padding: 5px;">
                            @if($detail && $detail->bukti_pendukung)
                                {{ $detail->bukti_pendukung }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </table>
            </td>
        </tr>
        @endforeach
    </table>
    @endforeach

    <!-- Signatures -->
    <table>
        <tr>
            <td style="width: 33%">
                Nama Asesi:<br>
                <span class="font-bold">{{ $asesmen->user->userData->nama ?? $asesmen->user->nama ?? $asesmen->user->name ?? 'N/A' }}</span>
            </td>
            <td style="width: 33%">
                Tanggal:<br>
                {{ \App\Support\TanggalIndonesia::panjang($asesmen->tgl_asesi_setuju ?? $asesmen->kertas_tanggal) }}
            </td>
            <td style="width: 34%">
                Tanda Tangan Asesi:<br>
                <div class="signature-box">
                    {{-- Gambar tanda tangan hanya bila peserta sendiri yang mengirim APL-02 ini. --}}
                    @if ($asesmen->tgl_asesi_setuju)
                        @if (! empty($signatureData))
                            <img src="{{ $signatureData }}" style="max-height: 60px; max-width: 150px;">
                        @endif
                    @elseif ($asesmen->kertas_tanggal)
                        Ditandatangani pada berkas fisik
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <th colspan="3" class="bg-light-orange text-left" style="text-align: left; padding: 8px;">Ditinjau oleh Asesor:</th>
        </tr>
        <tr>
            @if ($tampilkanAdmin)
                <td style="width: 33%">
                    Nama Asesor/Admin:<br>
                    <span class="font-bold">
                        @if($asesmen->asesor)
                            {{ $asesmen->asesor->userData->nama ?? $asesmen->asesor->nama ?? $asesmen->asesor->name ?? 'N/A' }}
                        @else
                            -
                        @endif
                    </span>
                </td>
            @endif
            <td @if ($tampilkanAdmin) style="width: 33%" @else colspan="3" @endif>
                Rekomendasi:<br>
                @if($asesmen->hasil_asesmen === 'kompeten')
                Asesmen dapat dilanjutkan / <del>tidak dapat dilanjutkan</del>
                @elseif($asesmen->hasil_asesmen === 'belum_kompeten')
                <del>Asesmen dapat dilanjutkan</del> / tidak dapat dilanjutkan
                @else
                Asesmen dapat dilanjutkan / tidak dapat dilanjutkan
                @endif
                @if (! $tampilkanAdmin)
                    <br>Tanggal:
                    {{ \App\Support\TanggalIndonesia::panjang($asesmen->tgl_asesor_setuju) }}
                @endif
            </td>
            @if ($tampilkanAdmin)
                <td style="width: 34%">
                    Tanda Tangan dan Tanggal:<br>
                    <div class="signature-box">
                        {{-- Hanya tanda tangan asesor yang benar-benar me-review; bila tidak ada, dikosongkan. --}}
                        @if($asesmen->tgl_asesor_setuju && $asesmen->asesor && ! empty($asesorSignatureData))
                            <img src="{{ $asesorSignatureData }}" style="max-height: 50px; max-width: 150px;">
                        @endif
                    </div>
                    Tanggal:
                    {{ \App\Support\TanggalIndonesia::panjang($asesmen->tgl_asesor_setuju) }}
                </td>
            @endif
        </tr>
    </table>

    <div style="font-size: 8pt; font-style: italic;">
        Diadaptasi dari template yang disediakan di Departemen Pendidikan dan Pelatihan, Australia.<br>
        Merancang instrumen asesmen dalam VET. 2008
    </div>

</body>

</html>
