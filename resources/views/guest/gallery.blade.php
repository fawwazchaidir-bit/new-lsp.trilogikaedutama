@extends('layouts.front.main')
@section('style')
    <style>
        .gallery {
            max-width: 1000px;
            margin: auto;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-left: -10px;
            margin-right: -10px;
        }

        .grid-item {
            width: 30%;
            margin-bottom: 15px;
            padding: 10px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .title {
            margin-top: 5px;
            font-size: 14px;
            font-weight: bold;
            color: #333;
            /* Sesuaikan warna */
        }

        .grid-item img {
            width: 100%;
            border-radius: 8px;

            display: block;
        }

        .grid-item img:hover {
            /* width: 105%; */
            transform: translateY(-5px);
            transition: 0.3s;
        }

        @media (max-width: 768px) {
            .grid-item {
                width: 48%;
            }

            /* 2 kolom di layar kecil */
        }

        @media (max-width: 480px) {
            .grid-item {
                width: 100%;
            }

            /* 1 kolom di layar sangat kecil */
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
        <section id="starter-section" class="starter-section section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Galery</h2>
                <p>Galery kegiatan trilogika edutama</p>
            </div><!-- End Section Title -->
            <!-- https://dummyimage.com/1080x1080 -->

            <div class="container" data-aos="fade-up">
                <div class="grid">
                    @foreach ($gallery as $item)
                        <div class="grid-item">
                            <img class="border" src="{{ asset('image/portofolio/' . $item->image) }}" alt="Image">
                            <p class="title"><small>{{ $item->title }}</small></p>
                        </div>
                    @endforeach
                </div>
                <div class="row">
                    <div class="col-10 mx-auto">
                        {{ $gallery->links() }}
                    </div>
                </div>
            </div>

        </section><!-- /Starter Section Section -->

    </main>
@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/masonry/4.2.2/masonry.pkgd.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var grid = document.querySelector('.grid');
            new Masonry(grid, {
                itemSelector: '.grid-item',
                columnWidth: '.grid-item',
                percentPosition: true
            });
        });
    </script>
@endsection
