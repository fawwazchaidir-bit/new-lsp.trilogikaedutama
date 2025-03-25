@extends('layouts.front.main')
@section('content')
    <main class="main">
        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="hero-bg">
                <img src="{{ asset('newfront') }}/assets/img/hero-bg-light.webp" alt="">
            </div>
            <div class="container">
                <div class="row row-cols-1 row-cols-lg-2">
                    <div class="col text-center d-flex flex-column justify-content-center">
                        <h1 data-aos="fade-up">Trilogika <span>Edutama</span></h1>
                        <p data-aos="fade-up" data-aos-delay="100">Lembaga Training, Riset, dan Konsultan SDM untuk
                            Mewujudkan
                            Indonesia Emas 2045.<br></p>
                        <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="200">
                            <a href="#about" class="btn-get-started">Get Started</a>
                            {{-- <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8"
                                class="glightbox btn-watch-video d-flex align-items-center"><i
                                    class="bi bi-play-circle"></i><span>Watch
                                    Video</span></a> --}}
                        </div>
                    </div>
                    <div class="col">
                        <img src="{{ asset('newfront') }}/assets/img/hero-services-img.png" class="img-fluid hero-img"
                            alt="" data-aos="zoom-out" data-aos-delay="300">
                    </div>
                </div>
            </div>

        </section><!-- /Hero Section -->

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
                                <p class="description">Lorem, ipsum dolor sit amet consectetur adipisicing elit. In, velit.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->

                    <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item d-flex">
                            <div class="icon flex-shrink-0"><i class="bi bi-camera-video"></i></div>
                            <div>
                                <h4 class="title"><a href="{{ route('page.category.program', 'webinar') }}"
                                        class="stretched-link">Webinar</a></h4>
                                <p class="description">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quos, ea.
                                </p>
                            </div>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item d-flex">
                            <div class="icon flex-shrink-0"><i class="bi bi-mortarboard"></i></div>
                            <div>
                                <h4 class="title"><a href="{{ route('page.category.program', 'kelas_internasional') }}"
                                        class="stretched-link">Kelas Internasional</a>
                                </h4>
                                <p class="description">Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore,
                                    dicta!</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item d-flex">
                            <div class="icon flex-shrink-0"><i class="bi bi-house"></i></div>
                            <div>
                                <h4 class="title"><a href="{{ route('page.category.program', 'kelas_reguler') }}"
                                        class="stretched-link">Kelas Reguler</a>
                                </h4>
                                <p class="description">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Similique,
                                    nulla?</p>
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


                <div class="row justify-content-between text-bg-primary-2 rounded " data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-12">
                        <div class="row content">
                            <div class="col-4 d-none d-lg-block">
                                <div class="d-flex align-items-end justify-content-center">
                                    <img class="img-fluid" src="{{ asset('newfront') }}/assets/img/feature.png"
                                        alt="">
                                </div>
                            </div>
                            <div class="col-12 col-lg-8 p-4">
                                <h2 class="text-white fw-bold">Tingkatkan Kemampuan Profesionalmu Bersama Kami !</h2>
                                <p class="">
                                    Kamu dapat belajar dan mengasah kemampuan profesionalmu melalui berbagai materi dan
                                    pelatihan yang
                                    dirancang sesuai dengan kebutuhan industri.
                                    Jangan lewatkan kesempatan untuk berkembang dan menjadi lebih kompetitif di
                                    bidangmu. Mari mulai
                                    perjalanan belajarmu sekarang!
                                </p>
                                <a href="#" class="btn btn-lg btn-light text-red">Selengkapnya</a>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Features Item -->


                <!-- Features Item -->

            </div>

        </section>
        <!-- /Features Details Section -->



        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container">

                <div class="row gy-4">

                    <div class="col-lg-6 content mb-5" data-aos="fade-up" data-aos-delay="100">
                        <p class="who-we-are">trilogika edutama training institute</p>
                        <h3>Kenal lebih dekat dengan kami!</h3>
                        <p class="fst-italic">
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

                    <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
                        <div class="row gy-4">
                            <div class="col-6">
                                <img src="{{ asset('newfront') }}/assets/img/about-company-1.jpg" class="img-fluid"
                                    alt="">
                            </div>
                            <div class="col-6">
                                <div class="row gy-4">
                                    <div class="col-lg-12">
                                        <img src="{{ asset('newfront') }}/assets/img/about-company-2.jpg"
                                            class="img-fluid" alt="">
                                    </div>
                                    <div class="col-lg-12">
                                        <img src="{{ asset('newfront') }}/assets/img/about-company-3.jpg"
                                            class="img-fluid" alt="">
                                    </div>
                                </div>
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

                <div class="row justify-content-around gy-4">

                    <div class="col-lg-6 d-flex flex-column justify-content-center order-2 order-lg-1" data-aos="fade-up"
                        data-aos-delay="100">
                        <h3>Wujudkan Kompetensi Anda Bersama Trilogika Edutama</h3>
                        <p>Di Trilogika Edutama, Anda akan belajar dari instruktur yang berpengalaman dan kompeten di
                            bidangnya.
                            Kami menyediakan berbagai program pelatihan yang dirancang untuk memenuhi kebutuhan industri
                            dan individu
                            yang ingin meningkatkan daya saing di dunia kerja</p>

                        <div class="row">

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-easel flex-shrink-0"></i>
                                <div>
                                    <h4>Pelatihan Berbasis Kompetensi</h4>
                                    <p> Program pelatihan kami dirancang sesuai dengan Standar Kompetensi Kerja Nasional
                                        Indonesia (SKKNI)
                                    </p>
                                </div>
                            </div>

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-patch-check flex-shrink-0"></i>
                                <div>
                                    <h4>Sertifikasi BNSP Resmi</h4>
                                    <p>Dapatkan sertifikasi kompetensi yang diakui secara nasional dan meningkatkan
                                        kredibilitas Anda di
                                        dunia kerja.</p>
                                </div>
                            </div>

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-person-check flex-shrink-0"></i>
                                <div>
                                    <h4>Instruktur Berpengalaman</h4>
                                    <p>Belajar dari instruktur yang ahli di bidangnya dan memiliki pengalaman praktis di
                                        industri.</p>
                                </div>
                            </div>

                            <div class="col-lg-6 icon-box d-flex">
                                <i class="bi bi-bag-check flex-shrink-0"></i>
                                <div>
                                    <h4>Fasilitas Lengkap</h4>
                                    <p>Nikmati lingkungan belajar yang nyaman dan dilengkapi dengan fasilitas pelatihan
                                        yang mendukung
                                        proses pembelajaran.</p>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="features-image col-lg-5 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="200">
                        <img src="{{ asset('newfront') }}/assets/img/features-3.jpg" alt="">
                    </div>

                </div>

            </div>

        </section>
        <!-- /More Features Section -->

        <!-- Clients Section -->
        <section section id="clients" class="clients section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Partner kami</h2>
                <p>Kerjasama dengan beberapa mitra kami</p>
            </div>
            <div class="container" data-aos="fade-up">

                <div class="row gy-4">

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-1.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-2.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-3.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-4.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-5.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-6.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-7.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-8.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->

                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-9.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->
                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-10.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->
                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-11.webp" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->
                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-12.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->
                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-13.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->
                    <div class="col-xl-2 col-md-3 col-4 client-logo">
                        <img src="{{ asset('newfront') }}/assets/img/clients/client-14.png" class="img-fluid"
                            alt="">
                    </div><!-- End Client Item -->
                </div>

            </div>

        </section>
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
