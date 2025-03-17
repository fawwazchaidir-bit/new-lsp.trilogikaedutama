@extends('layouts.front.main')
@section('content')
    <main class="main">
        <!-- Page Title -->
        <div class="page-title" data-aos="fade" style="margin-top: 100px">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Service Details</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Service Details</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Service Details Section -->
        <section id="service-details" class="service-details section">

            <div class="container-fluid">

                <div class="row gy-5 px-5">

                    <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">

                        <div class="service-box">
                            <h4>Kategori</h4>
                            <div class="services-list">
                                <a href="{{ route('page.programs', ['category' => 'all']) }}"
                                    class="{{ request('category') == 'all' ? 'active' : '' }}"><i
                                        class="bi bi-arrow-right-circle"></i>All
                                    Program</a>
                                <a href="{{ route('page.category.program', 'pelatihan_berbasis_kompetensi') }}"
                                    class="{{ request()->segment(2) == 'pelatihan_berbasis_kompetensi' ? 'active' : '' }}"><i
                                        class="bi bi-arrow-right-circle"></i><span>Pelatihan berbasis
                                        Kompetensi</span></a>
                                <a href="{{ route('page.category.program', 'webinar') }}"
                                    class="{{ request()->segment(2) == 'webinar' ? 'active' : '' }}"><i
                                        class="bi bi-arrow-right-circle"></i><span>Webinar</span></a>
                                <a href="{{ route('page.category.program', 'kelas_internasional') }}"
                                    class="{{ request()->segment(2) == 'kelas_internasional' ? 'active' : '' }}"><i
                                        class="bi bi-arrow-right-circle"></i><span>Kelas Internasional</span></a>
                                <a href="{{ route('page.category.program', 'kelas_reguler') }}"
                                    class="{{ request()->segment(2) == 'kelas_reguler' ? 'active' : '' }}"><i
                                        class="bi bi-arrow-right-circle"></i><span>Kelas Reguler</span></a>
                            </div>
                        </div><!-- End Services List -->

                    </div>

                    <div class="col-lg-9 ps-lg-3" data-aos="fade-up" data-aos-delay="200">
                        <div class="row row-cols-1 row-cols-lg-3 g-4">
                            @forelse ($programs as $program)
                                <div class="col">
                                    <div class="card shadow">
                                        <img src="{{ asset('image/program/' . $program->image) }}" alt=""
                                            class="img-fluid rounded-top">
                                        <div class="card-body">
                                            <h6 class="fw-bold mb-3">{{ $program->title }}</h6>
                                            <a href="{{ route('program.slug', $program->slug) }}"
                                                class="btn btn-primary-2">Daftar Sekarang</a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <h4 class="text-center">Program tidak ditemukan</h4>
                            @endforelse

                        </div>

                    </div>
                    <div class="row mt-5">
                        <div class="col-8 mx-auto">
                            {{ $programs->links() }}
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Service Details Section -->

    </main>
@endsection
