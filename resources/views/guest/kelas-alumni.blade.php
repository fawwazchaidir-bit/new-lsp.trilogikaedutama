@extends('layouts.front.main')
@section('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <style>
        .testimonial-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .testimonial-header h2 {
            font-weight: 700;
        }

        .testimonial-nav button {
            background: none;
            border: 1px solid #ccc;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            margin-left: 8px;
            cursor: pointer;
        }

        .testimonial-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
            overflow: hidden;
        }

        .testimonial-content {
            padding: 40px;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .testimonial-text {
            font-size: 16px;
            line-height: 1.7;
            color: #333;
        }

        .testimonial-name {
            margin-top: 32px;
            font-weight: 700;
        }

        .testimonial-role {
            font-weight: 600;
            color: #444;
        }

        .testimonial-divider {
            height: 1px;
            background: #e5e5e5;
            margin: 24px 0;
        }

        .testimonial-link {
            font-weight: 600;
            text-decoration: none;
            color: #000;
        }

        .testimonial-dots {
            margin-top: auto;
        }

        .testimonial-dots span {
            width: 8px;
            height: 8px;
            background: #ccc;
            border-radius: 50%;
            display: inline-block;
            margin-right: 6px;
        }

        .testimonial-dots span.active {
            background: #333;
        }

        /* Image */
        .testimonial-image {
            height: 100%;
        }

        .testimonial-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Footer link */
        .testimonial-footer {
            text-align: right;
            margin-top: 24px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .testimonial-content {
                padding: 24px;
            }
        }

        /* //coba swiper */
        .testimonial-slider {
            padding-bottom: 50px;
        }

        .testimonial-card-slider {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 460px;
        }

        .testimonial-video {
            position: relative;
            aspect-ratio: 16/9;
            background: #000;
        }

        .testimonial-video iframe {
            width: 100%;
            height: 100%;
        }

        .testimonial-body {
            padding: 20px;
        }

        .testimonial-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .testimonial-profile img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #8b0000;
        }

        .testimonial-name {
            font-weight: 700;
        }

        .testimonial-role {
            font-size: 13px;
            color: #555;
        }

        .testimonial-stars {
            color: #f4c430;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .testimonial-text {
            font-size: 14px;
            line-height: 1.6;
            color: #333;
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
                    <li class="current">Alumni Kami</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- TESTIMONIAL SECTION -->
    <section class="section">
        <div class="container">

            <!-- HEADER -->
            
            <div class="container section-title" data-aos="fade-up">
                    <h2 class="fw-bold">Testimoni Alumni</h2>
            </div>

            <!-- CARD -->
            <div class="swiper testimonial-slider" data-aos="fade-up">
                <div class="swiper-wrapper">

                    <!-- SLIDE 1 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-slider">

                            <!-- VIDEO -->
                            <div class="testimonial-video">
                                <iframe src="https://www.youtube.com/embed/wTq7wdlWGWs"
                                        title="Testimoni Alumni"
                                        allowfullscreen></iframe>
                            </div>

                            <!-- BODY -->
                            <div class="testimonial-body">

                                <div class="testimonial-profile">
                                    <img src="{{ asset('newfront') }}/assets/img/Hazwan.png">
                                    <div>
                                        <div class="testimonial-name">Dery Sudrajat</div>
                                        <div class="testimonial-role">
                                            Android Engineer · <strong>Industrial Bank of Korea</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="testimonial-stars">
                                    ★★★★★
                                </div>

                                <p class="testimonial-text">
                                    Bermula dari rasa penasaran yang dipicu oleh komputer lama milik ayahnya,
                                    hingga akhirnya berkarier di bidang teknologi.
                                </p>

                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 2 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-slider">

                            <div class="testimonial-video">
                                <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                                        allowfullscreen></iframe>
                            </div>

                            <div class="testimonial-body">
                                <div class="testimonial-profile">
                                    <img src="{{ asset('image/alumni/fawwaz.jpg') }}">
                                    <div>
                                        <div class="testimonial-name">Fawwaz Chaidir</div>
                                        <div class="testimonial-role">
                                            Software Engineer · <strong>MGG Software</strong>
                                        </div>
                                    </div>
                                </div>

                                {{-- <div class="testimonial-stars">★★★★★</div> --}}

                                <p class="testimonial-text">
                                    Setelah ikut program, saya langsung memahami arah belajar
                                    dan berhasil bekerja secara profesional.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 3 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-slider">
                            <div class="testimonial-video">
                                <iframe src="https://www.youtube.com/embed/9bZkp7q19f0"
                                        allowfullscreen></iframe>
                            </div>

                            <div class="testimonial-body">
                                <div class="testimonial-profile">
                                    <img src="{{ asset('image/alumni/faiz.jpg') }}">
                                    <div>
                                        <div class="testimonial-name">Faiz Rasyid</div>
                                        <div class="testimonial-role">
                                            Fullstack Developer · <strong>CCN Singapore Airlines</strong>
                                        </div>
                                    </div>
                                </div>

                                {{-- <div class="testimonial-stars">★★★★★</div> --}}

                                <p class="testimonial-text">
                                    Salary saya meningkat signifikan dan sekarang bekerja
                                    di perusahaan internasional.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- SLIDE 4 -->
                    <div class="swiper-slide">
                        <div class="testimonial-card-slider">
                            <div class="testimonial-video">
                                <iframe src="https://www.youtube.com/embed/9bZkp7q19f0"
                                        allowfullscreen></iframe>
                            </div>

                            <div class="testimonial-body">
                                <div class="testimonial-profile">
                                    <img src="{{ asset('newfront') }}/assets/img/Hazwan.png">
                                    <div>
                                        <div class="testimonial-name">Faiz Rasyid</div>
                                        <div class="testimonial-role">
                                            Fullstack Developer · <strong>CCN Singapore Airlines</strong>
                                        </div>
                                    </div>
                                </div>

                                {{-- <div class="testimonial-stars">★★★★★</div> --}}

                                <p class="testimonial-text">
                                    Salary saya meningkat signifikan dan sekarang bekerja
                                    di perusahaan internasional.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- NAVIGATION -->
                {{-- <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div> --}}
            </div>

            <!-- FOOTER -->
            {{-- <div class="testimonial-footer">
                <a href="#" class="testimonial-link">
                    Lihat semua →
                </a>
            </div> --}}

        </div>
    </section>

</main>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
new Swiper('.testimonial-slider', {
    slidesPerView: 3,
    spaceBetween: 24,
    loop: true,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        0: {
            slidesPerView: 1
        },
        768: {
            slidesPerView: 2
        },
        1200: {
            slidesPerView: 3
        }
    }
});
</script>
@endsection