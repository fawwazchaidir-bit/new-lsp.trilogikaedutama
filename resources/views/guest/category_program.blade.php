@extends('layouts.front.main')
@php
    // Meta Pixel: Search event untuk halaman kategori/browsing program
    $metaPixelEvent = 'Search';
    $metaPixelData = [
        'page_type' => 'category',
        'content_category' => $parent->name ?? ($child->name ?? 'All Programs'),
        'search_string' => $parent->name ?? ($child->name ?? 'All Programs'),
    ];
@endphp
@section('content')

<style>
.card-img-wrapper {
    aspect-ratio: 16 / 9;
    height: auto;
    /* height: 250px;  */
    /* overflow: hidden; */
}

.card-img-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;          /* crop rapi */
}

/* Judul max 2 baris */
.card-title,
.card-body h6 {
    display: "-webkit-box;";
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 3em;
}

/* Dorong tombol ke bawah */
.card-body {
    display: flex;
    flex-direction: column;
}

.card-body a {
    margin-top: auto;
}
</style>

    <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('page.home') }}">Home</a></li>
                    <li class="current">Program</li>
                </ol>
            </nav>
        </div>
    </div>
        <!-- End Page Title -->

        <!-- Service Details Section -->
        <section id="service-details" class="service-details section">

            <div class="container-fluid">

                {{-- <div class="row gy-5 px-5"> --}}
                <div class="row gy-5 px-1 px-md-5">

                    <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">

                        <div class="service-box">
                            <h4>Kategori</h4>
                            <div class="services-list">
                                <a href="{{ route('page.programs') }}" class="{{ request()->routeIs('page.programs') ? 'active' : '' }}">
                                    <i class="bi bi-arrow-right-circle"></i>All Program
                                </a>
                                @foreach(($parents ?? []) as $p)
                                    <a href="{{ route('page.category.program', $p->slug) }}" class="{{ request()->segment(2) == $p->slug ? 'active' : '' }}">
                                        <i class="bi bi-arrow-right-circle"></i><span>{{ $p->name }}</span>
                                    </a>
                                    @if($p->children->count())
                                        <div class="ms-4 my-2">
                                            @foreach($p->children as $c)
                                                <a href="{{ route('page.category.program', $c->slug) }}" class="d-block {{ request()->segment(2) == $c->slug ? 'active' : '' }}">
                                                    <i class="bi bi-dot"></i>{{ $c->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <!-- End Services List -->

                    </div>

                    <div class="col-lg-9 ps-lg-3" data-aos="fade-up" data-aos-delay="200">
                        @if(isset($parent) && !isset($child) && isset($subcategories) && $subcategories->count())
                            <div class="mb-4">
                                <h5 class="mb-3">Sub Kategori {{ $parent->name }}</h5>
                                <div class="row row-cols-1 row-cols-md-3 g-3">
                                    @foreach($subcategories as $sub)
                                        <div class="col">
                                            <a href="{{ route('page.category.program', $sub->slug) }}" class="text-decoration-none">
                                                <div class="card shadow h-100">
                                                    @php
                                                        $catImage = $sub->image ?? null;
                                                        $isUrl = $catImage && (str_starts_with($catImage, 'http://') || str_starts_with($catImage, 'https://'));
                                                        $paths = [];
                                                        if ($catImage) {
                                                            $paths[] = public_path('image/category/' . $catImage);
                                                            $paths[] = public_path('image/program/' . $catImage);
                                                            $paths[] = public_path('image/' . $catImage);
                                                        }
                                                        $found = null;
                                                        foreach ($paths as $p) {
                                                            if ($p && file_exists($p)) { $found = $p; break; }
                                                        }
                                                    @endphp
                                                    @if($isUrl)
                                                        <img src="{{ $catImage }}" alt="{{ $sub->name }}" class="img-fluid rounded-top">
                                                    @elseif($found)
                                                        @php $rel = str_replace(public_path(), '', $found); $rel = ltrim(str_replace('\\', '/', $rel), '/'); @endphp
                                                        <img src="{{ asset($rel) }}" alt="{{ $sub->name }}" class="img-fluid rounded-top">
                                                    @else
                                                        <img src="{{ asset('image/templageimgcategory.jpg') }}" alt="{{ $sub->name }}" class="img-fluid rounded-top">
                                                    @endif
                                                    <div class="card-body">
                                                        <h6 class="fw-bold mb-0">{{ $sub->name }}</h6>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        @if(isset($child) || !isset($parent))
                        <div class="row row-cols-1 row-cols-lg-3 g-4">
                            @forelse ($programs as $program)
                                <div class="col">
                                    <div class="card shadow h-100 d-flex flex-column">
                                        {{-- <img src="{{ asset('image/program/' . $program->image) }}" alt=""
                                            class="img-fluid rounded-top"> --}}
                                            <div class="card-img-wrapper">
                                                <img src="{{ asset('image/program/' . $program->image) }}"
                                                    alt="{{ $program->title }}"
                                                    class="card-img-top">
                                            </div>
                                        <div class="card-body">
                                            {{-- <h6 class="fw-bold mb-3">{{ $program->title }}</h6>
                                            <a href="{{ route('program.slug', $program->slug) }}"
                                                class="btn btn-primary-2">Selengkapnya</a> --}}
                                            <h6 class="fw-bold card-title mb-3">
                                                {{ $program->title }}
                                            </h6>

                                            <a href="{{ route('program.slug', $program->slug) }}"
                                            class="btn btn-primary-2">
                                            Selengkapnya
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <h4 class="text-center">Program tidak ditemukan</h4>
                            @endforelse

                        @endif

                    </div>
                    <div class="row mt-5">
                        <div class="col-8 mx-auto">
                            @if(isset($child) || !isset($parent))
                                {{ $programs->links() }}
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Service Details Section -->

    </main>
@endsection
