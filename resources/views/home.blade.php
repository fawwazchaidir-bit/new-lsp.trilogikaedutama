@extends('layouts.main')
@section('style')
<style>
    .card-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        max-width: 1250px;
        margin: 150px auto;
        padding: 20px;
        gap: 20px;
    }

    .card-list .card-item {
        background: #fff;
        padding: 26px;
        border-radius: 8px;
        box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.04);
        list-style: none;
        cursor: pointer;
        text-decoration: none;
        border: 2px solid transparent;
        transition: border 0.5s ease;
    }

    .card-list .card-item:hover {
        border: 2px solid #000;
    }

    .card-list .card-item img {
        width: 100%;
        aspect-ratio: 16/9;
        border-radius: 8px;
        object-fit: cover;
    }

    .card-list span {
        display: inline-block;
        background: #F7DFF5;
        margin-top: 32px;
        padding: 8px 15px;
        font-size: 0.75rem;
        border-radius: 50px;
        font-weight: 600;
    }

    .card-list .developer {
        background-color: #F7DFF5;
        color: #B22485;
    }

    .card-list .designer {
        background-color: #d1e8ff;
        color: #2968a8;
    }

    .card-list .editor {
        background-color: #d6f8d6;
        color: #205c20;
    }

    .card-item h3 {
        color: #000;
        font-size: 1.438rem;
        margin-top: 28px;
        font-weight: 600;
    }

    .card-item .arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        transform: rotate(-35deg);
        height: 40px;
        width: 40px;
        color: #000;
        border: 1px solid #000;
        border-radius: 50%;
        margin-top: 40px;
        transition: 0.2s ease;
    }

    .card-list .card-item:hover .arrow {
        background: #000;
        color: #fff;
    }

    @media (max-width: 1200px) {
        .card-list .card-item {
            padding: 15px;
        }
    }

    @media screen and (max-width: 980px) {
        .card-list {
            margin: 0 auto;
        }
    }






    .customer-logos {
        padding: 20px
    }

    /* h2 {
        text-align: center;
        padding: 20px;
    } */
    .slick-slide {
        margin: 0 20px;
    }

    .slick-slide img {
        width: 100%;
        height: auto;
        object-fit: contain;
        max-height: 100px;
        /* Set the desired maximum height */
    }

    .slick-slider {
        position: relative;
        display: block;
        box-sizing: border-box;
    }

    .slick-list {
        position: relative;
        display: block;
        overflow: hidden;
        margin: 0;
        padding: 0;
    }

    .slick-track {
        position: relative;
        top: 0;
        left: 0;
        display: block;
    }

    .slick-slide {
        display: none;
        float: left;
        height: 100%;
        min-height: 1px;
    }

    .slick-slide img {
        display: block;
    }

    .slick-initialized .slick-slide {
        display: block;
    }

    .copy {
        padding-top: 250px;
    }

    section.our-facts {
        background-color: var(--bs-gray-900);
    }

    section.our-article {
        background-color: var(--bs-gray-900);
    }

    footer {
        background-color: #a12c2f;
        background-position: center center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        background-size: cover;
    }

    section.apply-now {
        background-image: url("{{asset('front/assets/images/upn-bg.jpg')}}");
        background-position: center center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        background-size: cover;
        padding: 40px 0px;
    }

    .meeting-item .down-content h4 {
        font-size: 18px;
        color: #1f272b;
        font-weight: 600;
        display: flex;
        margin-bottom: 15px;
    }

    section.contact-us {
        background-color: var(--bs-gray-900);
        padding: 10px 0px 0px 0px;
    }

    section.our-courses {
        background-color: var(--bs-gray-900);
    }

    section.upcoming-meetings {
        background-color: var(--bs-gray-900);
    }

    .tiles {
        font-size: 0;
        text-align: center;
    }

    .tiles .tile {
        display: inline-block;
        margin: 10px;
        text-align: left;
        opacity: 0.99;
        overflow: hidden;
        position: relative;
        border-radius: 3px;
        box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.05);
    }

    .tiles .tile:before {
        content: "";
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.8) 100%);
        width: 100%;
        height: 50%;
        opacity: 0;
        position: absolute;
        top: 100%;
        left: 0;
        z-index: 2;
        transition-property: top, opacity;
        transition-duration: 0.3s;
    }

    .tiles .tile img {
        display: block;
        max-width: 100%;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
    }

    .tiles .tile .details {
        font-size: 16px;
        padding: 20px;
        color: #fff;
        position: absolute;
        bottom: 0;
        left: 0;
        z-index: 3;
    }

    .tiles .tile .details span {
        display: block;
        opacity: 0;
        position: relative;
        top: 100px;
        transition-property: top, opacity;
        transition-duration: 0.3s;
        transition-delay: 0s;
    }

    .tiles .tile .details .title {
        line-height: 1;
        font-weight: 600;
        font-size: 18px;
    }

    .tiles .tile .details .info {
        line-height: 1.2;
        margin-top: 5px;
        font-size: 12px;
        font-weight: 300;
        color: #dee2e6;
    }

    .tiles .tile:focus:before,
    .tiles .tile:focus span,
    .tiles .tile:hover:before,
    .tiles .tile:hover span {
        opacity: 1;
    }

    .tiles .tile:focus:before,
    .tiles .tile:hover:before {
        top: 50%;
    }

    .tiles .tile:focus span,
    .tiles .tile:hover span {
        top: 0;
    }

    .tiles .tile:focus .title,
    .tiles .tile:hover .title {
        transition-delay: 0.15s;
    }

    .tiles .tile:focus .info,
    .tiles .tile:hover .info {
        transition-delay: 0.25s;
    }
</style>
@endsection
@section('content')
<!-- ***** Main Banner Area Start ***** -->
<section class="section main-banner" id="top" data-section="section1">
    <video autoplay muted loop id="bg-video">
        <source src="{{asset('front')}}/assets/images/course-video.mp4" type="video/mp4" />
    </video>

    <div class="video-overlay header-text">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="caption">
                        <h6>Selamat Datang di</h6>
                        <h2>Trilogika Edutama</h2>
                        <p>Lembaga training riset dan konsultan sumber daya manusia.
                            sebagai Lembaga professional yang bergerak melakukan training dan sertifikasi untuk
                            mewujudkan Indonesia emas 2045
                        </p>
                        <div class="main-button-red">
                            <!-- <div class="scroll-to-section"><a href="#contact">Join Us Now!</a></div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Main Banner Area End ***** -->

<section class="services">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="owl-service-item owl-carousel">
                    @foreach ($cards as $card)
                    <div class="item" style="height: 300px;">
                        <div class="icon">
                            <i class="{{$card->icon}}" style="font-size: 3em; color: orange;"></i>
                        </div>
                        <div class="down-content">
                            <h4>{{$card->title}}</h4>
                            <p>{{$card->content}}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="upcoming-meetings" id="meetings">
    <div class="container">
        <div class="row mt-5">
            <div class="col-lg-12">
                <div class="section-heading">

                </div>
            </div>
            <div class="col-lg-12">
                <h1 class="text-white">Up Coming Program</h1>
                <p class="text-white mb-2">Program ini didesain untuk meningkatkan kualitas SDM di Indonesia melalui program pendidikan yang berkualitas. Kami berkomitmen untuk membuka pintu akses pendidikan yang lebih luas untuk masyarakat</p>

            </div>
            <div class="col-lg-12 text-white mb-3">
                <div class="row g-2">
                    @foreach ($programs as $program )
                    <div class="col-md-4">
                        <div class="tiles">
                            <a href="{{ route('program.slug',$program->slug) }}" class="thumbnail tile">
                                <img src="{{asset('image/program/'.$program->image)}}" class="img-fluid">
                                <div class="details">
                                    <span class="title">{{$program->title}}</span>
                                    <span class="info">{!! strip_tags(Str::words($program->content,'10','...')) !!}</span>
                                </div>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="d-flex justify-content-center">

                <a href="{{route('page.programs')}}" class="btn btn-lg btn-danger" style="background-color: #a12c2f; border: none;">
                    Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                </a>

            </div>

            <div class="d-flex justify-content-center">

            </div>
        </div>
    </div>
    </div>
</section>

<section class="our-facts">
    <div class="container">
        <div class="d-flex justify-content-end">
            <div class="mb-3 col-md-6">
                <h1 class="text-white">Portofolio Trilogika Edutama</h1>
                <p class="text-white">Proyek yang sudah berhasil dilaksanakan oleh Trilogika Edutama dalam membangun ekosistem sumberdaya yang unggul.</p>
            </div>
        </div>
        <div class="row g-2">
            @foreach ($portofolios as $porto)
            <div class="col-md-4">
                <div class="tiles">
                    <a href="{{route('portofolio.slug',$porto->slug)}}" class="thumbnail tile">
                        <img src="{{asset('image/portofolio/'.$porto->image)}}" style="height: 40vh; object-fit: cover;">
                        <div class="details">
                            <span class="title">{{$porto->title}}</span>
                            <span class="info">{!! strip_tags(Str::words($porto->content,'10','...')) !!}</span>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center">
            <a href="{{route('page.list.portofolio')}}" class="btn btn-lg btn-danger" style="background-color: #a12c2f; border: none;">
                Selengkapnya <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- <section class="our-courses" id="courses">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2>Pelatihan Populer</h2>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="owl-courses-item owl-carousel">
                    @foreach ($courses as $course)
                    <div class="col mb-3">
                        <a href="{{route('course.slug',$course->slug)}}">
<div class="card border-light rounded-0 p-1 bg-transparent" style="height: 400px;">
    <img src="{{asset('image/course')}}/{{$course->image}}" class="img-fluid object-fit-cover" alt="...">
    <div class="card-body">
        <h5 class="text-uppercase text-warning fw-light">{{$course->title}}</h5>
        <p class="text-white" style="font-size: small;">{!! Str::words(strip_tags($course->content), 15, ' ...') !!}</p>
    </div>
</div>
</a>
</div>

@endforeach
</div>
</div>
</div>
</div>
</section> --}}






<section class="our-article" id="article">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center">
                    <h2>Artikel Terbaru</h2>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card-list">
                    @foreach($articles as $article)
                    <a href="{{ route('article.slug', $article->slug) }}" class="card-item">
                        <img src="{{asset('image/article/'.$article->image)}}" alt="Gambar {{ $loop->iteration }}" style="height: 240px; object-fit: cover;">
                        <span class="article-category">{{ $article->category }}</span>
                        <h3>{{ \Illuminate\Support\Str::words($article->title, 6) }}</h3>
                        <p>{!! \Illuminate\Support\Str::words(strip_tags($article->content), 10, ' ...') !!}</p>
                        <div class="arrow">
                            <i class="fas fa-arrow-right card-icon"></i>
                        </div>
                    </a>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center">
                    <a href="{{ route('page.articles') }}" class="btn btn-lg btn-danger" style="background-color: #a12c2f; border: none;">
                        Selengkapnya <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="container-1 "><br><br><br>
        <h2 class="text-center font-weight-bold text-white">Our Partners</h2><br><br>
        <section class="customer-logos slider ">
            <div class="slide"><img src="{{ asset('image/partner/dinsos-sleman1.png') }}" alt="Dinsos-sleman logo"></div>
            <div class="slide"><img src="{{ asset('image/partner/disnaker-sleman-1.png') }}" alt="Disnaker-sleman logo"></div>
            <div class="slide"><img src="{{ asset('image/partner/pt-lsp.png') }}" alt="Pt-lsp logo"></div>
            <div class="slide"><img src="{{ asset('image/partner/lampung.png') }}" alt="lampung logo"></div>
            <div class="slide"><img src="{{ asset('image/partner/pnl.png') }}" alt="Pnl logo"></div>
            <div class="slide"><img src="{{ asset('image/partner/unu.png') }}" alt="Unu logo"></div>
            <div class="slide"><img src="{{ asset('image/partner/upn.png') }}" alt="Upn logo"></div>
        </section>
    </div>
    <hr>
</section>


@endsection
@section('script')
<script>
    $(document).ready(function() {
        $('.customer-logos').slick({
            slidesToShow: 6,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false,
            dots: false,
            pauseOnHover: false,
            responsive: [{
                breakpoint: 768,
                setting: {
                    slidesToShow: 4
                }
            }, {
                breakpoint: 520,
                setting: {
                    slidesToShow: 3
                }
            }]
        });
    });
</script>
@endsection