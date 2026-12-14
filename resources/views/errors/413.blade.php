{{-- Kiriman melebihi post_max_size. Muncul sebelum sesi dimulai, jadi tidak memakai layout aplikasi. --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiriman terlalu besar</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; padding: 3rem 1.25rem; color: #1f2937; line-height: 1.5; }
        main { max-width: 32rem; margin: 0 auto; }
        a { color: #1d4ed8; }
    </style>
</head>

<body>
    <main>
        <h1>Kiriman terlalu besar</h1>
        <p>Server tidak dapat menerima kiriman ini, jadi isi dan berkas pada kiriman ini belum tersimpan.</p>
        <p>Dokumen persyaratan maksimal {{ \App\Models\BuktiPersyaratan::MAKS_LABEL }} per berkas. Perkecil berkas
            atau kirim lebih sedikit berkas sekaligus, lalu coba lagi.</p>
        <p><a href="{{ url()->previous() }}">Kembali ke halaman sebelumnya</a></p>
    </main>
</body>

</html>
