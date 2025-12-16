@extends('layouts.front.main')
@section('style')
    <style>
        ul.custom-list {
            list-style: none;
            /* Hilangkan bullet bawaan */
            padding-left: 0;
        }

        ul.custom-list li {
            position: relative;
            padding-left: 30px;
            /* Spasi untuk ikon */
            margin-bottom: 5px;
            margin-top: 5px;
        }

        ul.custom-list li::before {
            content: "\F26B";
            /* Unicode untuk bi-check-circle */
            font-family: "bootstrap-icons";
            position: absolute;
            left: 0;
            font-size: 1.2rem;
            /* Ukuran ikon */
        }

        /* Styling konten seperti Blogspot */
        .program-content {
            font-size: 16px;
            line-height: 1.8;
            color: #333;
            word-wrap: break-word;
        }

        /* Styling untuk gambar dalam konten */
        .program-content img {
            max-width: 100% !important;
            height: auto !important;
            display: block;
            margin: 20px auto;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        /* Styling paragraf */
        .program-content p {
            margin-bottom: 1.2em;
            text-align: justify;
        }

        /* Styling heading */
        .program-content h1,
        .program-content h2,
        .program-content h3,
        .program-content h4,
        .program-content h5,
        .program-content h6 {
            margin-top: 1.5em;
            margin-bottom: 0.8em;
            font-weight: 600;
            line-height: 1.3;
            color: #222;
        }

        /* Styling list */
        .program-content ul,
        .program-content ol {
            margin: 1em 0;
            padding-left: 2em;
        }

        .program-content li {
            margin-bottom: 0.5em;
        }

        /* Styling blockquote */
        .program-content blockquote {
            border-left: 4px solid #0d6efd;
            padding-left: 1em;
            margin: 1.5em 0;
            font-style: italic;
            color: #555;
        }

        /* Styling link */
        .program-content a {
            color: #0d6efd;
            text-decoration: none;
        }

        .program-content a:hover {
            text-decoration: underline;
        }

        /* Styling video embed */
        .program-content iframe {
            max-width: 100%;
            display: block;
            margin: 20px auto;
            border-radius: 8px;
        }

        /* Styling code */
        .program-content code {
            background-color: #f5f5f5;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }

        .program-content pre {
            background-color: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            margin: 1.5em 0;
        }

        /* Styling table jika ada */
        .program-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5em 0;
        }

        .program-content table th,
        .program-content table td {
            border: 1px solid #ddd;
            padding: 8px 12px;
            text-align: left;
        }

        .program-content table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .program-content {
                font-size: 15px;
            }

            .program-content img {
                margin: 15px auto;
            }
        }
    </style>
@endsection
@section('content')
    <main class="main">

        <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('page.home') }}">Home</a></li>
                    <li><a href="{{ route('page.programs') }}">Program</a></li>
                    <li class="current">Program Details</li>
                </ol>
            </nav>
        </div>
    </div>

        <!-- Page Title -->
        {{-- <div class="page-title" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <!-- <h1 class="mb-2 mb-lg-0">Starter Page</h1> -->
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Starter Page</li>
                    </ol>
                </nav>
            </div>
        </div> --}}
        <!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section ">
            <div class="container-fluid">

                @if($program->status !== 'active')
                    <div class="row px-4 mb-4">
                        <div class="col-12 col-lg-9 mx-auto">
                            <div class="alert alert-warning d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
                                <div>
                                    <strong>Program Tidak Aktif</strong><br>
                                    Pendaftaran untuk program ini saat ini sudah ditutup. Silakan hubungi kami untuk informasi lebih lanjut.
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="row gy-3 px-4">

                {{-- <div class="row gy-3 px-4"> --}}
                    <div class="row gy-3 px-1 px-md-4">
                    </div>
                    <div class="col-12 col-lg-6 mb-4 ps-3 d-flex flex-column justify-content-between">
                        <div class="row">
                            <div class="col-12">
                                <h3>{{ $program->title }}</h3>
                            </div>
                            <div class="col-12 py-2">
                                <div class="d-flex gap-1 flex-column">
                                    <div>
                                        <i class="bi bi-award"></i> {{ strtoupper($program->setifikasi ?? 'pelatihan') }}
                                    </div>
                                    <div>
                                        <i class="bi bi-calendar3"></i>
                                        @if($nextSchedule)
                                            {{ optional($nextSchedule->start_time)->format('d M Y') }} - {{ optional($nextSchedule->end_time)->format('d M Y') }}
                                        @else
                                            Jadwal belum tersedia
                                        @endif
                                    </div>
                                    <div>
                                        <i class="bi bi-people"></i> {{ $nextSchedule->quota ?? $program->quota }} Quota
                                    </div>
                                    <div>
                                        <i class="bi bi-camera-video"></i> full online
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 g-2">

                                
                                {{-- <div class="d-flex gap-2"> --}}
                                <div class="d-flex flex-wrap gap-2">
                                    <!-- <a href="" class="btn btn-primary-2 px-4">Daftar Sekarang</a> -->
                                    <a href="#informasi" class="btn btn-outline-primary-2 flex-fill flex-md-grow-0">Informasi</a>
                                    {{-- <a href="#informasi" class="btn btn-outline-primary-2">Informasi</a> --}}
                                    {{-- <a href="#peluangKarir" class="btn btn-outline-primary-2">Peluang Karir</a> --}}
                                    <a href="#kurikulum" class="btn btn-outline-primary-2 flex-fill flex-md-grow-0">Kurikulum</a>
                                    <a href="#jadwal" class="btn btn-outline-primary-2 flex-fill flex-md-grow-0">Jadwal</a>
                                    <a href="#instruktur" class="btn btn-outline-primary-2 flex-fill flex-md-grow-0">Instruktur</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-12 col-lg-3 d-flex justify-content-center align-items-baseline"> --}}
                        <div class="col-12 col-lg-3 d-flex justify-content-center justify-content-lg-start align-items-start">
                        <div class="card p-2 shadow">
                            <div class="card-body">
                                {{-- <div class="d-flex justify-content-between ">
                                    <p class="fs-5 text-secondary">Harga: </p>
                                    <p class=" fs-5 text-secondary"><del>Rp 2.520.000</del></p>
                                </div> --}}
                                <div class="d-flex justify-content-between ">
                                    <p class="fs-4 fw-bold text-red">Harga: </p>
                                    <p class=" fs-4 fw-bold text-red">Rp {{ number_format($program->harga, 0, ',', '.') }}
                                    </p>
                                </div>
                                <!-- <div class="d-flex justify-content-between ">
                                                                                                              <p class=" fs-4 fw-bold text-red">Rp 2.520.000</p>
                                                                                                             </div> -->
                                <div class="d-flex flex-column">
                                    <p class="text-center text-secondary">
                                        Daftarkan dirimu sekarang dan dapatkan harga spesial
                                    </p>
                                    @if($program->status === 'active')
                                        {{-- <a href="{{ route('mendaftar.program', $program->link) }}" --}}
                                        <a href="#jadwal"
                                            class="btn btn-primary-2 w-100 align-self-end">Pilih Jadwal & Daftar</a>
                                    @else
                                        <button class="btn btn-secondary w-100 align-self-end" disabled>
                                            <i class="bi bi-lock me-2"></i>Pendaftaran Ditutup
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="mt-5 border-bottom border-2"></div> -->
                </div>
            </div>
        </section><!-- /Starter Section Section -->

        <div data-bs-spy="scroll" data-bs-target="#navbar-example" data-bs-offset="50" class="scrollspy-example">
            <!-- informasi -->
            <section id="informasi" class="informasi section ">
                <div class="container">
                    <div class="row">
                        {{-- <div class="col-10 col-lg-10 mx-auto"> --}}
                        <div class="col-12 col-lg-10 mx-auto">
                            <h2>Informasi</h2>
                            <div class="program-content">
                                {!! $program->content !!}
                            </div>
                            {{-- <b>Lorem ipsum dolor sit amet: </b>

                            <ul class="custom-list">
                                <li>Satu</li>
                                <li>Dua</li>
                                <li>Tiga</li>
                            </ul> --}}
                        </div>
                    </div>
                </div>
            </section>
            <!-- end informasi -->

            <section id="kurikulum">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h2>Kurikulum</h2>

                            @php
                                $kurikulum = json_decode($program->kurikulum, true);
                            @endphp

                            @if($kurikulum && is_array($kurikulum) && count($kurikulum) > 0)
                                <div class="accordion" id="accordionKurikulum">
                                    @foreach($kurikulum as $index => $section)
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#kurikulum-{{ $index }}"
                                                    aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                                    aria-controls="kurikulum-{{ $index }}">
                                                    {{ $section['title'] ?? 'Section ' . ($index + 1) }}
                                                </button>
                                            </h2>
                                            <div id="kurikulum-{{ $index }}"
                                                class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                                data-bs-parent="#accordionKurikulum">
                                                <div class="accordion-body">
                                                    @if(isset($section['materi']) && is_array($section['materi']) && count($section['materi']) > 0)
                                                        <ol>
                                                            @foreach($section['materi'] as $materi)
                                                                <li class="border-bottom mb-3">
                                                                    <div class="d-flex justify-content-between">
                                                                        <div>{{ $materi['name'] ?? 'Materi' }}</div>
                                                                        <div class="">{{ $materi['jp'] ?? '0' }} JP</div>
                                                                    </div>
                                                                </li>
                                                            @endforeach
                                                        </ol>
                                                    @else
                                                        <p class="text-muted">Belum ada materi untuk section ini.</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> Kurikulum untuk program ini sedang dalam proses penyusunan.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <section id="jadwal" class="section mt-4">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-lg-10 mx-auto">
                            <h2>Jadwal Tersedia</h2>
                            @if($program->activeSchedules->isEmpty())
                                <p class="text-muted">Belum ada jadwal aktif.</p>
                            @else
                                <div class="row g-3">
                                    @foreach($program->activeSchedules as $schedule)
                                        <div class="col-md-6">
                                            <div class="card h-100 shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <span class="badge bg-primary text-uppercase">{{ $schedule->status }}</span>
                                                        <small class="text-muted">Quota: {{ $schedule->quota }}</small>
                                                    </div>
                                                    <p class=\"mb-2\"><i class=\"bi bi-calendar3\"></i> Jadwal: {{ optional($schedule->start_time)->format('d M Y H:i') }} - {{ optional($schedule->end_time)->format('d M Y H:i') }}</p>
                                                    {{-- coba start --}}
                                                        @php
                                                            $today = \Carbon\Carbon::now();
                                                        @endphp

                                                        @if($program->status === 'active' && $schedule->end_time && $today->lte($schedule->end_time))
                                                            <a class="btn btn-outline-primary w-100"
                                                            href="{{ route('mendaftar.program', $program->link) }}?schedule_id={{ $schedule->id }}">
                                                                Pilih Jadwal Ini
                                                            </a>
                                                        @else
                                                            <button class="btn btn-secondary w-100" disabled>
                                                                <i class="bi bi-lock me-1"></i> Pendaftaran Ditutup
                                                            </button>
                                                        @endif
                                                    {{-- coba end --}}
                                                
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <section id="instruktur" class="instruktur">
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-lg-10 mx-auto">
                    <h1 class="mb-3">Instruktur</h1>
                    <div class="card shadow mb-5">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-8 col-lg-2 mb-3 text-center mx-auto">
                                    <img src="https://dummyimage.com/300x300"
                                        class="img-fluid rounded-circle"
                                        alt="">
                                </div>

                                <div class="col-12 col-lg-10">
                                    <div class="d-flex flex-column gap-1">
                                        <h3>Suparjono S.Pd</h3>
                                        <div>
                                            <i class="bi bi-briefcase fs-5"></i>
                                            Instruktur Pertama
                                        </div>
                                        <div>
                                            <i class="bi bi-clock fs-5"></i>
                                            4 tahun pengalaman
                                        </div>
                                        <div class="mt-3">
                                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim ab quas culpa cumque ad excepturi necessitatibus veritatis dignissimos est tempore?</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    </div>

                </div>
            </section>
        </div>

    </main>
@endsection
