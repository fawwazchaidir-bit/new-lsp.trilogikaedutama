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
    </style>
@endsection
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <!-- <h1 class="mb-2 mb-lg-0">Starter Page</h1> -->
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Starter Page</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Starter Section Section -->
        <section id="starter-section" class="starter-section section ">
            <div class="container-fluid">
                <div class="row gy-3 px-4">
                    <div class="col-12 col-lg-3">
                        <img src="{{ asset('image/program/' . $program->image) }}" class="img-fluid rounded" alt="">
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
                                            {{ optional($nextSchedule->event_start)->format('d M Y') }} - {{ optional($nextSchedule->event_end)->format('d M Y') }}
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

                                <div class="d-flex gap-2">
                                    <!-- <a href="" class="btn btn-primary-2 px-4">Daftar Sekarang</a> -->
                                    <a href="#informasi" class="btn btn-outline-primary-2">Informasi</a>
                                    <a href="#peluangKarir" class="btn btn-outline-primary-2">Peluang Karir</a>
                                    <a href="#kurikulum" class="btn btn-outline-primary-2">Kurikulum</a>
                                    <a href="#instruktur" class="btn btn-outline-primary-2">Instruktur</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-3 d-flex justify-content-center align-items-baseline">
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
                                    <a href="{{ route('mendaftar.program', $program->link) }}"
                                        class="btn btn-primary-2 w-100 align-self-end">Pilih Jadwal & Daftar</a>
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
                        <div class="col-10 col-lg-10 mx-auto">
                            <h2>Informasi</h2>
                            <div class="">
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

                            <div class="accordion" id="accordionPanelsStayOpenExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true"
                                            aria-controls="panelsStayOpen-collapseOne">
                                            Accordion Item #1
                                        </button>
                                    </h2>
                                    <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <ol>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false"
                                            aria-controls="panelsStayOpen-collapseTwo">
                                            Accordion Item #2
                                        </button>
                                    </h2>
                                    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse">
                                        <div class="accordion-body">
                                            <ol>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree"
                                            aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                                            Accordion Item #3
                                        </button>
                                    </h2>
                                    <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse">
                                        <div class="accordion-body">
                                            <ol>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                                <li class="border-bottom mb-3">
                                                    <div class="d-flex justify-content-between">
                                                        <div>Lorem ipsum dolor sit amet</div>
                                                        <div class="">4 JP</div>
                                                    </div>
                                                </li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                                                    <p class="mb-1"><i class="bi bi-calendar2-plus"></i> Registrasi: {{ optional($schedule->registration_start)->format('d M Y') }} - {{ optional($schedule->registration_end)->format('d M Y') }}</p>
                                                    <p class="mb-2"><i class="bi bi-calendar3"></i> Event: {{ optional($schedule->event_start)->format('d M Y') }} - {{ optional($schedule->event_end)->format('d M Y') }}</p>
                                                    <a class="btn btn-outline-primary w-100" href="{{ route('mendaftar.program', $program->link) }}?schedule_id={{ $schedule->id }}">Pilih Jadwal Ini</a>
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
                    <h1 class="mb-3">Instruktur</h1>
                    <div class="row shadow p-3 mb-5 rounded border">
                        <div class="col-8 col-lg-2 mb-3 text-center mx-auto">
                            <img src="https://dummyimage.com/300x300" class="img-fluid rounded-circle" alt="">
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
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque minus, quidem
                                        harum quia itaque
                                        debitis et facere aliquam accusamus similique quo! Aliquid, dicta. Tempore
                                        consectetur laudantium
                                        nemo, sapiente explicabo fugiat.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </main>
@endsection
