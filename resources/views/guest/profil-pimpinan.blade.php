@extends('layouts.front.main')

@section('content')

<style>
 .leader-item {
    background: #F2F2F2;
    border-radius: 16px;
    padding: 24px;
    display: flex;
    gap: 24px;
    align-items: center;
    border: 1px solid #eee;
    box-shadow: 0 6px 20px rgba(0,0,0,.06);
}

.leader-photo {
    width: 220px;
    height: 260px;
    flex-shrink: 0;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #212121; /* aksen biru seperti figma */
    background: linear-gradient(135deg, #430602, #8C1007);
}

.leader-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* .leader-info {
    background: #F2F2F2;
} */

.leader-info h4 {
    font-weight: 700;
    margin-bottom: 6px;
}

.leader-role {
    color: #c5161d;
    font-weight: 600;
    margin-bottom: 12px;
}

.leader-info p {
    color: #666;
    margin-bottom: 0;
}

/* Mobile */
@media (max-width: 768px) {
    .leader-item {
        flex-direction: column;
        text-align: center;
    }

    .leader-photo {
        width: 100%;
        height: 300px;
    }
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

            {{-- <div class="row gy-5 justify-content-center">
                

            
                     <div class="col-6 col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="leader-card shadow-sm rounded-4 overflow-hidden bg-white">

                        <div class="leader-img">
                        <img src="{{ asset('image/profilpimpinan/hazwan-iskandar-jaya.png') }}" class="leader-image" alt="">
                        </div>

                        <div class="p-4">
                            <h5 class="fw-bold mb-1">Hazwan Iskandar Jaya, S.P., M.M., CMT-ASEAN</h5>
                            <span class="text-danger fw-semibold">Founder of Trilogika Edutama</span>

                        

                        </div>
                    </div>
                </div>

                
                    <div class="col-6 col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="leader-card shadow-sm rounded-4 overflow-hidden bg-white">

                        <div class="leader-img">
                            <img src="{{ asset('image/profilpimpinan/fawwaz-chaidir.png') }}" class="leader-image" alt="">
                        </div>

                        <div class="p-4">
                            <h5 class="fw-bold mb-1">Fawwaz Chaidir, S.Psi</h5>
                            <span class="text-danger fw-semibold">Co-Founder & CEO of Trilogika Edutama</span>
                     
                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="row gy-4">

                <!-- LEADER 1 -->
                <div class="col-12" data-aos="fade-up">
                    <div class="leader-item">
                        
                        <div class="leader-photo">
                            <img src="{{ asset('newfront') }}/assets/img/Hazwan.png" alt="">
                        </div>

                        <div class="leader-info">
                            <h4>Hazwan Iskandar Jaya, S.P., M.M., CMT-ASEAN</h4>
                            <div class="leader-role">Founder of Trilogika Edutama</div>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                            </p>
                        </div>

                    </div>
                </div>

                <!-- LEADER 2 -->
                <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                    <div class="leader-item">

                        <div class="leader-photo">
                            <img src="{{ asset('newfront') }}/assets/img/fix-1.png" alt="">
                        </div>

                        <div class="leader-info">
                            <h4>Fawwaz Chaidir, S.Psi.</h4>
                            <div class="leader-role">Co-Founder & CEO of Trilogika Edutama</div>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit,
                                sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>


</main>
@endsection
