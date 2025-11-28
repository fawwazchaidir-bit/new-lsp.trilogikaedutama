@extends('layouts.front.main')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('page.home') }}">Home</a></li>
                    <li class="current">Visi Misi</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Visi Misi Section -->
    <section class="section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2 class="fw-bold">Visi & Misi</h2>
        </div>

        <div class="container">

            <!-- VISI -->
            <div class="p-5 mb-5 rounded-4 text-white" 
                 style="background: linear-gradient(135deg, #b30000, #4a0000);" 
                 data-aos="fade-up">

                <h2 class="fw-bold mb-3 text-white">Visi</h2>
                <p class="fs-5 mb-0">
                    Lembaga yang kredibel sebagai partner dalam meningkatkan kualitas Sumber Daya Manusia Indonesia berbasis kompetensi secara komprehensif.
                </p>
            </div>

            <!-- MISI + VIDEO -->
            <div class="row g-4 mb-5">

                <!-- VIDEO -->
                <div class="col-md-6" data-aos="fade-right">
                    <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
                        <iframe src="https://www.youtube.com/embed/wTq7wdlWGWs?si=gwh5vNHQUFAHjCe0"
                                title="YouTube video" allowfullscreen></iframe>
                    </div>
                </div>

                <!-- MISI -->
                <div class="col-md-6" data-aos="fade-left">
                    <div class="p-4 bg-white rounded-4 shadow-sm border">

                        <h2 class="fw-bold mb-4">Misi</h2>

                        <ul class="list-unstyled fs-6">
                            <li class="mb-3">
                                <strong>1.</strong> Menyelenggarakan berbagai studi, pelatihan (bimtek), vokasi dan pemagangan dalam bidang sumber daya manusia dan produktivitas.
                            </li>
                            <li class="mb-3">
                                <strong>2.</strong> Merencanakan, memasarkan, menyelenggarakan, hingga mengevaluasi program pengembangan sumber daya manusia.
                            </li>
                            <li class="mb-3">
                                <strong>3.</strong> Memberikan layanan terbaik dengan fokus pada pemecahan masalah sumber daya manusia.
                            </li>
                        </ul>

                    </div>
                </div>

            </div>

            <!-- MENGAPA PERLU SERTIFIKASI -->
            <div class="p-5 rounded-4 text-white shadow-sm"
                 style="background: #1c1c1c;" 
                 data-aos="fade-up">

                <h2 class="fw-bold mb-3 text-white">Mengapa Perlu Sertifikasi?</h2>

                <p class="mb-0">
                    Dalam rangka menuju Masyarakat Ekonomi ASEAN, Trilogika Edutama Yogyakarta sebagai lembaga Pendidikan Vokasi dan Pelatihan Ketenagakerjaan menyediakan berbagai skema sertifikasi profesi untuk memberikan Program Sertifikasi.
                    Sertifikat Kompetensi membuktikan bahwa seseorang telah memiliki kemampuan dan keahlian dalam hal pengetahuan, keterampilan, dan sikap kerja yang sesuai dengan tuntutan pekerjaannya.
                </p>
            </div>

        </div>

    </section>

</main>
@endsection
