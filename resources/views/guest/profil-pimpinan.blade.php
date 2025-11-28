@extends('layouts.front.main')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('page.home') }}">Home</a></li>
                    <li class="current">Profil Pimpinan</li>
                </ol>
            </nav>
        </div>
    </div>

<!-- Section Leader -->
    <section class="leader-section py-5">
        <div class="container">
            
            <div class="section-title text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Pimpinan Perusahaan</h2>
                <p class="text-muted mt-2">Profil para pemimpin yang berperan dalam mengarahkan visi dan misi perusahaan.</p>
            </div>

            <div class="row gy-5">

                <!-- CARD 1 -->
                <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="leader-card shadow-sm rounded-4 overflow-hidden bg-white">

                        <div class="leader-img">
                            <img src="{{ asset('image/profilpimpinan/hazwan-iskandar-jaya.png') }}" class="img-fluid w-100" alt="">
                        </div>

                        <div class="p-4">
                            <h4 class="fw-bold mb-1">HAZWAN ISKANDAR JAYA</h4>
                            <span class="text-danger fw-semibold">Founder of Trilogika Edutama</span>

                            <hr>

                            <a class="btn btn-light d-flex justify-content-between align-items-center w-100"
                               data-bs-toggle="collapse"
                               href="#leader1"
                               role="button">

                                <span class="fw-semibold">Detail</span>
                                <i class="bi bi-chevron-down"></i>

                            </a>

                            <div class="collapse mt-3" id="leader1">
                                <h6 class="fw-bold">Kontak :</h6>
                                <ul class="small">
                                    <li>0816-4221-324</li>
                                    <li>@hazwaniskandar</li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                <div class="col-md-6 col-xl-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="leader-card shadow-sm rounded-4 overflow-hidden bg-white">

                        <div class="leader-img">
                            <img src="{{ asset('image/profilpimpinan/fawwaz-chaidir.png') }}" class="img-fluid w-100" alt="">
                        </div>

                        <div class="p-4">
                            <h4 class="fw-bold mb-1">FAWWAZ CHAIDIR</h4>
                            <span class="text-danger fw-semibold">Co-Founder & CEO of Trilogika Edutama</span>

                            <hr>

                            <a class="btn btn-light d-flex justify-content-between align-items-center w-100"
                               data-bs-toggle="collapse"
                               href="#leader2"
                               role="button">
                                <span class="fw-semibold">Detail</span>
                                <i class="bi bi-chevron-down"></i>
                            </a>

                            <div class="collapse mt-3" id="leader2">
                                <h6 class="fw-bold">Kontak :</h6>
                                <ul class="small">
                                    <li>0857-0124-6319</li>
                                    <li>@fawwaz.ch</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                

            </div>

        </div>
    </section>


</main>
@endsection
