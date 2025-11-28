@extends('layouts.front.main')

@section('content')
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('page.home') }}">Home</a></li>
                    <li class="current">Sejarah Perusahaan</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Sejarah Section -->
    <section class="history-page py-5">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
            <h2 class="fw-bold">Sejarah Perusahaan</h2>
        </div>

    <!-- Quote -->
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8">
                <figure data-aos="fade-up">
                    <blockquote class="blockquote fs-5">
                        Perjalanan adalah petualangan yang membawa kita melintasi beragam pengalaman dan tantangan,
                        mencakup lebih dari sekadar perpindahan dari satu tempat ke tempat lainnya. Ia adalah sebuah proses
                        pembelajaran yang memperluas pandangan, merangsang pertumbuhan pribadi, dan membuka pintu ke dunia yang luas.
                    </blockquote>
                    <figcaption class="blockquote-footer mt-3">
                        Hazwan Iskandar Jaya |
                        <cite title="Source Title">Founder Trilogika Edutama</cite>
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>

    <!-- Vertical Timeline -->
    <div class="container position-relative">

        <!-- Vertical line -->
        <div class="timeline-line"></div>

        <!-- TIMELINE ITEM 1 -->
        <div class="timeline-item left" data-aos="fade-right">
            <div class="timeline-content">
                <h3 class="year">2001</h3>
                <h5 class="fw-bold">Yayasan Bhakti Bangsa</h5>
                <p>Yayasan Bhakti Bangsa adalah sebuah lembaga sosial yang berdiri pada tahun 2001 dengan fokus pada bidang
                    sosial dan kemanusiaan. Berbasis di Yogyakarta, yayasan ini menjadi pilar dalam upaya meningkatkan
                    kesejahteraan masyarakat dan memperjuangkan hak kemanusiaan.</p>

                <img src="{{ asset('image/history/yayasanbhakti.jpg') }}"
                     class="img-fluid rounded shadow-sm">
            </div>
        </div>

        <!-- TIMELINE ITEM 2 -->
        <div class="timeline-item right" data-aos="fade-left">
            <div class="timeline-content">
                <h3 class="year">2019</h3>
                <h5 class="fw-bold">Trilogika Edutama</h5>
                <p>Trilogika Edutama adalah Lembaga Pendidikan Vokasi dan Pelatihan Ketenagakerjaan yang awalnya adalah
                Yayasan Bhakti Bangsa. Mengikuti perkembangan zaman dan kebutuhan industri, yayasan kemudian dikonversi
                menjadi lembaga profesional bernama Trilogika Edutama di tahun 2019.</p>

                <img src="{{ asset('image/history/trilogika.JPG') }}"
                     class="img-fluid rounded shadow-sm">
            </div>
        </div>

        <!-- TIMELINE ITEM 3 -->
        <div class="timeline-item left" data-aos="fade-right">
            <div class="timeline-content">
                <h3 class="year">2022</h3>
                <h5 class="fw-bold">LSP Pariwisata Indo Nusa</h5>
                <p>LSP Pariwisata Indo Nusa adalah lembaga sertifikasi profesi yang didirikan oleh GIPI. LSP ini hadir
                    untuk memberikan sertifikasi kompetensi bagi tenaga kerja sektor pariwisata agar lebih handal, kompeten,
                    dan berdaya saing.</p>

                <img src="{{ asset('image/history/lsppin.JPG') }}"
                     class="img-fluid rounded shadow-sm">
            </div>
        </div>

        <!-- TIMELINE ITEM 4 -->
        <div class="timeline-item right" data-aos="fade-left">
            <div class="timeline-content">
                <h3 class="year">2024</h3>
                <h5 class="fw-bold">Trilogika Beauty Academy</h5>
                <p>Trilogika Beauty Academy adalah lembaga pelatihan yang berfokus pada bidang kecantikan dengan tujuan
                    memberikan keterampilan berdaya guna bagi masyarakat Indonesia sebagai upaya mengurangi pengangguran.</p>

                <img src="{{ asset('image/history/tebeauty.jpg') }}"
                     class="img-fluid rounded shadow-sm">
            </div>
        </div>

    </div>

    <!-- JOIN US -->
    <div class="container text-center my-5" data-aos="fade-up">
        
        <a href="{{ route('page.category.program', 'pelatihan_berbasis_kompetensi') }}" class="btn join-btn px-5 py-3 rounded-pill fs-4 text-white">
            Join Us ↗<i class="fas fa-arrow-right ms-2"></i>
        </a>


    </div>

</section>

<!-- Custom CSS -->
<style>

.join-btn {
    background-color: #E41E63; 
    border: none;
    transition: 0.3s;
}

.join-btn:hover {
    background-color: #c51452; 
    transform: translateY(-2px);
}

.timeline-line {
    position: absolute;
    left: 50%;
    width: 4px;
    background: #d9d9d9;
    top: 0;
    bottom: 0;
    transform: translateX(-50%);
    border-radius: 2px;
}
.timeline-item {
    position: relative;
    width: 50%;
    padding: 30px 20px;
}
.timeline-item.left {
    float: left;
    text-align: right;
}
.timeline-item.right {
    float: right;
    text-align: left;
}
.timeline-content {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #eee;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}
.timeline-content img {
    margin-top: 15px;
    width: 100%;
    height: 230px;
    object-fit: cover;
    border-radius: 8px;
}
.year {
    font-size: 40px;
    font-weight: 700;
    color: #c5161d;
}
@media(max-width: 992px){
    .timeline-line { left: 8px; }
    .timeline-item {
        width: 100%;
        float: none;
        text-align: left !important;
    }
}
</style>


</main>
@endsection
