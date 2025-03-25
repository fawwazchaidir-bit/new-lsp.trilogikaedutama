@extends('layouts.front.main')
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
                <h2>Artikel</h2>
                <!-- <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p> -->
            </div>
            <!-- End Section Title -->

            <div class="container" data-aos="fade-up">

                <div class="row">
                    @foreach ($articles as $article)
                        <div class="col-12 col-md-6 col-lg-4 mb-5">
                            <div class="d-flex flex-column gap-2 justify-content-between position-relative">
                                <img src="{{ asset('image/article/' . $article->image) }}"
                                    class="img-fluid rounded object-fit-cover" alt="" style="max-height: 200px">
                                <small class="text-secondary mt-2">17 juli 2023</small>
                                <h4>Lorem ipsum dolor sit.</h4>
                                <div class="text-truncate">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                </div>
                                <a href="{{ route('article.slug', $article->slug) }}" class="stretched-link"></a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- paginate -->
                {{ $articles->links('pagination::bootstrap-5') }}
            </div>

        </section>
        <!-- /Starter Section Section -->

    </main>
@endsection
