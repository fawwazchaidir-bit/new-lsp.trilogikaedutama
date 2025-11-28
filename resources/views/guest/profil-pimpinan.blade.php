@extends('layouts.front.main')

@section('content')

<style>
    .leader-card {
        height: 100%;
    }
    .leader-image {
        height: 320px;
        object-fit: cover;
        width: 100%;
    }
</style>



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

            <div class="row gy-5 justify-content-center">
                

                <!-- CARD 1 -->
                     <div class="col-6 col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="leader-card shadow-sm rounded-4 overflow-hidden bg-white">

                        <div class="leader-img">
                        <img src="{{ asset('image/profilpimpinan/hazwan-iskandar-jaya.png') }}" class="leader-image" alt="">
                        </div>

                        <div class="p-4">
                            <h5 class="fw-bold mb-1">Hazwan Iskandar Jaya, S.P., M.M., CMT-ASEAN</h5>
                            <span class="text-danger fw-semibold">Founder of Trilogika Edutama</span>

                            {{-- <hr> --}}

                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                    <div class="col-6 col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="leader-card shadow-sm rounded-4 overflow-hidden bg-white">

                        <div class="leader-img">
                            <img src="{{ asset('image/profilpimpinan/fawwaz-chaidir.png') }}" class="leader-image" alt="">
                        </div>

                        <div class="p-4">
                            <h5 class="fw-bold mb-1">Fawwaz Chaidir, S.Psi</h5>
                            <span class="text-danger fw-semibold">Co-Founder & CEO of Trilogika Edutama</span>

                            {{-- <hr> --}}

                           
                        </div>
                    </div>
                </div>

                

            </div>

        </div>
    </section>


</main>
@endsection
