@extends('layouts.front.main')
@php
    // Meta Pixel: PageView dengan page_type untuk Homepage
    $metaPixelEvent = 'PageView';
    $metaPixelData = [
        'page_type' => 'home',
        'page_title' => 'Trilogika Edutama - Beranda',
    ];
@endphp
@section('content')
<style>
    .clients {
    padding: 60px 0;
}

.marquee {
    width: 100%;
    overflow: hidden;
    position: relative;

    /* fade kiri & kanan */
    -webkit-mask-image: linear-gradient(
        to right,
        transparent 0%,
        black 10%,
        black 90%,
        transparent 100%
    );

    mask-image: linear-gradient(
        to right,
        transparent 0%,
        black 10%,
        black 90%,
        transparent 100%
    );

}


.marquee-track {
    display: flex;
    gap: 40px;
    width: max-content;
}

.marquee:hover .marquee-track {
    animation-play-state: paused;
}

.client-logo {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

.client-logo img {
    max-height: 120px;
    width: auto;
    /* filter: grayscale(100%); */
    opacity: 0.7;
    transition: 0.3s;
}

.client-logo img:hover {
    /* filter: grayscale(0%); */
    opacity: 1;
}

/* ANIMATIONS */
.marquee-left .marquee-track {
    animation: marquee-left 35s linear infinite;
}

.marquee-right .marquee-track {
    animation: marquee-right 35s linear infinite;
}

@keyframes marquee-left {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

@keyframes marquee-right {
    from {
        transform: translateX(-50%);
    }
    to {
        transform: translateX(0);
    }
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .client-logo img {
        max-height: 85px;
    }

    .marquee-track {
        gap: 40px;
    }
}

.about-images img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 16px;
}

/* Grid utama */
.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px; /* 🔥 jarak horizontal & vertical konsisten */
}

/* Kolom kiri (1 gambar besar) */
.grid-big {
    height: 100%;
   
}

/* Kolom kanan (2 gambar stack) */
.grid-small {
    display: grid;
    grid-template-rows: 1fr 1fr;
    gap: 16px;
}

/* Responsive */
@media (max-width: 991px) {
    .about-grid {
        grid-template-columns: 1fr;
    }

    .grid-small {
        grid-template-rows: auto;
    }
}

</style>

    <main class="main">
        <!-- Hero Section -->
        {{-- <section id="hero" class="hero section">
            <div class="hero-bg">
                <img src="{{ asset('newfront') }}/assets/img/hero-home-bg-img.png" alt="">
            </div>
            <div class="container">
                
                <div class="row align-items-center gy-4">
                    <div class="col text-center d-flex flex-column justify-content-center">
                        <h1 data-aos="fade-up">Trilogika <span>Edutama</span></h1>
                        <p data-aos="fade-up" data-aos-delay="100">Lembaga Training, Riset, dan Konsultan SDM untuk
                            Mewujudkan
                            Indonesia Emas 2045.<br></p>
                        <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="200">
                            <a href="#about" class="btn-get-started">Get Started</a>
                            
                        </div>
                    </div>
                    <div class="col">
                        <img src="{{ asset('newfront') }}/assets/img/hero-home-img.png" class="img-fluid hero-img"
                            alt="" data-aos="zoom-out" data-aos-delay="300">
                    </div>
                </div>
            </div>

        </section> --}}
        <!-- /Hero Section -->

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="hero-bg">
                <img src="{{ asset('newfront') }}/assets/img/hero-home-bg-img.png" alt="">
            </div>

            <div class="container">
                <div class="row align-items-center gy-4">

                    <!-- TEXT -->
                    <div class="col-12 col-lg-6 text-center text-lg-start
                                d-flex flex-column justify-content-center
                                order-1 order-lg-1">

                        <h1 data-aos="fade-up">
                            Trilogika <span>Edutama</span>
                        </h1>

                        <p data-aos="fade-up" data-aos-delay="100">
                            Lembaga Training, Riset, dan Konsultan SDM untuk
                            Mewujudkan Indonesia Emas 2045.
                        </p>

                        <div class="d-flex justify-content-center justify-content-lg-start"
                            data-aos="fade-up" data-aos-delay="200">
                            <a href="#about" class="btn-get-started">Get Started</a>
                        </div>
                    </div>

                    <!-- IMAGE -->
                    <div class="col-12 col-lg-6 text-center order-2 order-lg-2">
                        <img src="{{ asset('newfront') }}/assets/img/hero-home-img.png"
                            class="img-fluid hero-img"
                            alt=""
                            data-aos="zoom-out"
                            data-aos-delay="300">
                    </div>

                </div>
            </div>
        </section>
        <!-- /Hero Section -->

        <!-- Featured Services Section -->
        <section id="featured-services" class="featured-services section light-background">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-item d-flex">
                            <div class="icon flex-shrink-0"><i class="bi bi-award"></i></div>
                            <div>
                                <h4 class="title"><a
                                        href="{{ route('page.category.program', 'pelatihan_berbasis_kompetensi') }}"
                                        class="stretched-link">Pelatihan Berbasis
                                        Kompetensi</a></h4>
                                <p class="description">Lembaga berbasis kompetensi adalah institusi pelatihan yang fokus mengembangkan keterampilan nyata sesuai standar industri
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->

                    <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item d-flex">
                            <div class="icon flex-shrink-0"><i class="bi bi-person-workspace"></i></div>
                            <div>
                                <h4 class="title"><a href="{{ route('page.category.program', 'seminar') }}"
                                        class="stretched-link">Seminar</a></h4>
                                <p class="description">Webinar adalah sesi pelatihan atau seminar yang dilakukan secara online, memungkinkan peserta belajar langsung dari instruktur tanpa harus hadir di lokasi.
                                </p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item d-flex">
                            <div class="icon flex-shrink-0"><i class="bi bi-people"></i></div>
                            <div>
                                <h4 class="title"><a href="{{ route('page.category.program', 'kelas_internasional') }}"
                                        class="stretched-link">Kerja Sama</a>
                                </h4>
                                <p class="description">Webinar adalah sesi pelatihan atau seminar yang dilakukan secara online, memungkinkan peserta belajar langsung dari instruktur tanpa harus hadir di lokasi.
                                    </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item d-flex">
                            <div class="icon flex-shrink-0"><i class="bi bi-mortarboard"></i></div>
                            <div>
                                <h4 class="title"><a href="{{ route('page.category.program', 'kelas_reguler') }}"
                                        class="stretched-link">Alumni</a>
                                </h4>
                                <p class="description">Kelas Alumni adalah program pengembangan lanjutan yang ditujukan khusus untuk lulusan, bertujuan memperdalam keterampilan, memperluas jaringan, dan meningkatkan kompetensi agar tetap relevan dengan kebutuhan industri.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </section>
        <!-- /Featured Services Section -->

        <!-- Features Section -->
        {{-- <section id="features" class="features section">


            <div class="container section-title" data-aos="fade-up">
                <h2 class="position-relative">Progam Pelatihan Baru</h2>
                <p>Program pelatihan di bidang pengembangan diri, manajemen, hingga keterampilan teknis.</p>
            </div>

            <div class="container">
                <div class="row justify-content-between">

                    <div class="col-lg-6 d-flex align-items-center mb-3">
                        <ul class="nav nav-tabs" data-aos="fade-up" data-aos-delay="100">
                            @foreach ($programs as $program)
                                <li class="nav-item">
                                    <a class="nav-link {{ $loop->first ? 'active show' : '' }}" data-bs-toggle="tab"
                                        data-bs-target="#features-tab-{{ $loop->iteration }}">
                                        <i class="bi bi-{{ $loop->iteration }}-circle"></i>
                                        <div class="">
                                            <h4>{{ $program->title }}</h4>
                                            <p class="d-none d-lg-block">

                                            </p>
                                        </div>
                                    </a>
                                </li>
                            @endforeach

                        </ul>

                    </div>

                    <div class="col-lg-5 d-lg-block d-md-none d-sm-none">
                        <div class="tab-content" data-aos="fade-up" data-aos-delay="200">
                            @foreach ($programs as $program)
                                <div class="tab-pane fade {{ $loop->first ? 'active show' : '' }}"
                                    id="features-tab-{{ $loop->iteration }}">
                                    <div class="position-relative">
                                        <img src="{{ asset('image/program/' . $program->image) }}" alt=""
                                            class="img-fluid">
                                        <div class="position-absolute top-0 start-0">
                                            <a href="" class="btn btn-primary-2 px-4 fs-5 shadow">
                                                Daftar Sekarang
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach





                        </div>

                    </div>

                </div>

            </div>

        </section> --}}
        <!-- /Features Section -->

        <!-- Features Details Section -->
        <!-- <section id="features-details" class="features-details section"> -->
        <section id="features-details">

            <div class="container">
                <div class="row justify-content-between text-bg-primary-2 rounded " style="background: linear-gradient(135deg, #8C1007, #430602);"  data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-12"> 
                        <div class="row content">
                            
                            <div class="row align-items-center gy-4">
                    
                                <div class="col-md-auto order-2 order-lg-1">
                                {{-- <div class="col-lg-6 d-none d-lg-block"> --}}
                                    <img class="img-fluid" src="{{ asset('newfront') }}/assets/img/fix-1.png"
                                        alt="">
                                </div>
                            
                                <div class="col order-1 order-lg-2">
                                {{-- <div class="col-lg-6"> --}}
                                    <h2 class="text-white fw-bold">Tingkatkan Kemampuan Profesionalmu Bersama Kami !</h2>
                                    <p class="" style="text-align: justify; font-size: 18px;">
                                        Kamu dapat belajar dan mengasah kemampuan profesionalmu melalui berbagai materi dan
                                        pelatihan yang dirancang sesuai dengan kebutuhan industri.
                                        Jangan lewatkan kesempatan untuk berkembang dan menjadi lebih kompetitif di
                                        bidangmu. Mari mulai
                                        perjalanan belajarmu sekarang!
                                    </p>
                                    <a href="#" class="btn btn-lg btn-outline-light">Selengkapnya</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- /Features Details Section -->



        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6 content mb-5" data-aos="fade-up" data-aos-delay="100">
                        <p class="who-we-are">trilogika edutama training institute</p>
                        <h3>Kenal lebih dekat dengan kami!</h3>
                        <p class="fst-italic" style="text-align: justify;">
                            Sebagai lembaga pelatihan, riset, dan konsultan SDM, memiliki peran penting dalam membangun
                            SDM yang
                            kompeten. Melalui program-program pelatihan bersertifikasi kompetensi BNSP, Trilogika
                            Edutama membantu
                            masyarakat, swasta, dan pemerintah daerah untuk meningkatkan kompetensi SDM di berbagai
                            bidang.
                        </p>
                        <ul>
                            <li><i class="bi bi-check-circle"></i> <span>Memberdayakan SDM Melalui Pelatihan
                                    Bersertifikasi Kompetensi
                                    BNSP. </span></li>
                            <li><i class="bi bi-check-circle"></i> <span>Membangun Jembatan Antara Pendidikan dan
                                    Industri,
                                    Menciptakan SDM Siap Kerja.</span></li>
                            <li><i class="bi bi-check-circle"></i> <span>Mitra Terpercaya Anda dalam Pengembangan SDM
                                    yang
                                    Berkelanjutan.</span></li>
                        </ul>
                        <!-- <a href="#" class="read-more"><span>Read More</span><i class="bi bi-arrow-right"></i></a> -->
                    </div>

                    {{-- <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
                        <div class="row gy-2">
                            <div class="col-6">
                                <img src="{{ asset('newfront') }}/assets/img/about-company-11.png" class="img-fluid"
                                    alt="">
                            </div>
                            <div class="col-6">
                                <div class="row gy-2">
                                    <div class="col-lg-12">
                                        <img src="{{ asset('newfront') }}/assets/img/about-company-22.png"
                                            class="img-fluid" alt="">
                                    </div>
                                    <div class="col-lg-12">
                                        <img src="{{ asset('newfront') }}/assets/img/about-company-33.png"
                                            class="img-fluid" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div> --}}

                    <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
                        <div class="about-grid">
                            <div class="grid-big">
                                <img src="{{ asset('newfront') }}/assets/img/about-company-11.png" alt="">
                            </div>
                            <div class="grid-small">
                                <img src="{{ asset('newfront') }}/assets/img/about-company-22.png" alt="">
                                <img src="{{ asset('newfront') }}/assets/img/about-company-33.png" alt="">
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- /About Section -->
        <!-- More Features Section -->
        <section id="more-features" class="more-features section">
            <div class="container">

                <div class="row align-items-center gy-4">

                    <!-- KIRI: TEXT -->
                    <div class="col-lg-6 d-flex flex-column justify-content-center"
                        data-aos="fade-up" data-aos-delay="100">

                        <h3>Wujudkan Kompetensi Anda Bersama Trilogika Edutama</h3>
                        <p style="text-align: justify;">
                            Di Trilogika Edutama, Anda akan belajar dari instruktur yang berpengalaman dan kompeten di
                            bidangnya. Kami menyediakan berbagai program pelatihan yang dirancang untuk memenuhi kebutuhan industri
                            dan individu yang ingin meningkatkan daya saing di dunia kerja
                        </p>

                        <div class="row gy-4">

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-easel flex-shrink-0"></i>
                                <div>
                                    <h4>Pelatihan Berbasis Kompetensi</h4>
                                    <p style="text-align: justify;">Program pelatihan kami dirancang sesuai dengan Standar Kompetensi Kerja Nasional
                                        Indonesia (SKKNI)</p>
                                </div>
                            </div>

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-patch-check flex-shrink-0"></i>
                                <div>
                                    <h4>Sertifikasi BNSP Resmi</h4>
                                    <p style="text-align: justify;">Dapatkan sertifikasi kompetensi yang diakui secara nasional dan meningkatkan
                                        kredibilitas Anda di
                                        dunia kerja.</p>
                                </div>
                            </div>

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-person-check flex-shrink-0"></i>
                                <div>
                                    <h4>Instruktur Berpengalaman</h4>
                                    <p style="text-align: justify;">Belajar dari instruktur yang ahli di bidangnya dan memiliki pengalaman praktis di
                                        industri.</p>
                                </div>
                            </div>

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-bag-check flex-shrink-0"></i>
                                <div>
                                    <h4>Fasilitas Lengkap</h4>
                                    <p style="text-align: justify;">Nikmati lingkungan belajar yang nyaman dan dilengkapi dengan fasilitas pelatihan
                                        yang mendukung proses pembelajaran.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- KANAN: IMAGE -->
                    <div class="col-lg-6 text-center" data-aos="fade-up" data-aos-delay="200">
                        <img src="{{ asset('newfront') }}/assets/img/features-33.png"
                            class="img-fluid rounded"
                            alt="">
                    </div>

                </div>

            </div>

        </section>
        <!-- /More Features Section -->

        {{-- coba start --}}
        <section id="clients" class="clients section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Partner kami</h2>
                <p>Kerjasama dengan beberapa mitra kami</p>
            </div>

            <div class="container-fluid overflow-hidden" data-aos="fade-up">

                <!-- ROW ATAS (KE KIRI) -->
                <div class="marquee marquee-left">
                    <div class="marquee-track">
                        @foreach($partners as $partner)
                            <div class="client-logo">
                                <img src="{{ asset('image/partner/'.$partner->image) }}"
                                    alt="{{ $partner->title }}">
                            </div>
                        @endforeach

                        {{-- duplicate untuk infinite --}}
                        @foreach($partners as $partner)
                            <div class="client-logo">
                                <img src="{{ asset('image/partner/'.$partner->image) }}"
                                    alt="{{ $partner->title }}">
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- ROW BAWAH (KE KANAN) -->
                <div class="marquee marquee-right mt-4">
                    <div class="marquee-track">
                        @foreach($partners as $partner)
                            <div class="client-logo">
                                <img src="{{ asset('image/partner/'.$partner->image) }}"
                                    alt="{{ $partner->title }}">
                            </div>
                        @endforeach

                        {{-- duplicate --}}
                        @foreach($partners as $partner)
                            <div class="client-logo">
                                <img src="{{ asset('image/partner/'.$partner->image) }}"
                                    alt="{{ $partner->title }}">
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>
        {{-- coba end --}}

        <!-- /Clients Section -->

        <!-- Faq Section -->
        <section id="faq" class="faq section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Frequently Asked Questions</h2>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

                        <div class="faq-container">

                            <div class="faq-item">
                                <h3>Bagaimana cara mendaftar program Training Of Trianer di Trilogika Edutama ?</h3>
                                <div class="faq-content">
                                    <p>TOT atau Training of Trainer adalah suatu program pelatihan untuk menjadi
                                        pelatih atau trainer. Cara daftarnya yaitu dengan melakukan pendaftaran online
                                        melalui
                                        <a href="{{ route('page.category.program', 'pelatihan_berbasis_kompetensi') }}"><u>link
                                                ini</u></a>. Setelah itu isi formulir dengan lengkap
                                        sesuai data
                                        peserta. selanjutnya
                                        dilanjutkan dengan step pembayaran langsung melalui sistem kami. Setelah selesai
                                        membayar maka admin dari Trilogika Akan menghubungi peserta melalui pesan WhatsApp
                                    </p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div><!-- End Faq item-->

                            <div class="faq-item">
                                <h3>Lokasi saya jauh dari tempat pelatihan Trilogika Edutama ?</h3>
                                <div class="faq-content">
                                    <p>Kami menyediakan pelatihan jarak kauh / daring / online, sehingga peserta tetap dapat
                                        mengikuti pelatihan dari kami </p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>
                            <div class="faq-item">
                                <h3>Apakah saya bisa mengikuti pelatihan sambil bekerja ?</h3>
                                <div class="faq-content">
                                    <p>Kami menyediakan pelatihan secara online yang di rekam menjadi video yang nantinya
                                        dapat di lihat lagi oleh para peserta yang berhalangan hadir dalam mengikuti
                                        pelatihan </p>
                                </div>
                                <i class="faq-toggle bi bi-chevron-right"></i>
                            </div>
                            <!-- End Faq item-->
                            <!-- End Faq item-->

                        </div>

                    </div><!-- End Faq Column-->

                </div>

            </div>

        </section><!-- /Faq Section -->

    </main>
@endsection
