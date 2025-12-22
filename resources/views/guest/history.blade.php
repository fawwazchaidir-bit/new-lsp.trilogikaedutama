@extends('layouts.front.main')



@section('content')

<!-- Custom CSS -->
<style>
/* Quote Box */
.quote-box {
    /* background: linear-gradient(135deg, #8b0000, #b11217); */
    background: linear-gradient(135deg, #8C1007, #430602);
    color: #fff;
    border-radius: 16px;
    padding: 32px;
    position: relative;
}

.quote-box blockquote {
    font-size: 18px;
    line-height: 1.7;
}

.quote-author {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 24px;
}

.quote-author img {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #fff;
    object-fit: cover;
    border: 1px solid #8b0000; /* aksen biru seperti figma */
}

/* History Card */
.history-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    border: 1px solid #eee;
    box-shadow: 0 6px 20px rgba(0,0,0,.06);
    height: 100%;
}

.history-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 12px;
    margin-top: 16px;
}

.history-year {
    font-size: 28px;
    font-weight: 800;
    color: #c5161d;
}

.history-title {
    font-weight: 700;
    margin-bottom: 8px;
}
</style>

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
    {{-- <div class="container">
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
    </div> --}}
    <div class="container mb-5">
        <div class="quote-box" data-aos="fade-up">
            <blockquote>
                “Perjalanan adalah petualangan yang membawa kita melintasi beragam
                pengalaman dan tantangan, mencakup lebih dari sekadar perpindahan
                dari satu tempat ke tempat lainnya. Ia adalah sebuah proses
                pembelajaran yang memperluas pandangan, merangsang pertumbuhan
                pribadi, dan membuka pintu ke dunia yang luas.”
            </blockquote>

            <div class="quote-author">
                <img src="{{ asset('newfront') }}/assets/img/Hazwan.png" alt="Founder">
                <div>
                    <strong>Hazwan Iskandar Jaya, S.P., M.M., CMT-ASEAN</strong><br>
                    <small>Founder of Trilogika Edutama</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Vertical Timeline -->
    {{-- <div class="container position-relative clearfix">

   
        <div class="timeline-line"></div>

     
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

    </div> --}}
    <div class="container">
        <div class="row g-4">

            <!-- 2001 -->
            <div class="col-lg-6" data-aos="fade-up">
                <div class="history-card">
                    <div class="history-year">2001</div>
                    <div class="history-title">Yayasan Bhakti Bangsa</div>
                    <p>
                        Yayasan Bhakti Bangsa adalah lembaga sosial yang berdiri pada
                        tahun 2001 dengan fokus pada bidang sosial dan kemanusiaan.
                    </p>
                    <img src="{{ asset('image/history/yayasanbhakti.jpg') }}">
                </div>
            </div>

            <!-- 2019 -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="history-card">
                    <div class="history-year">2019</div>
                    <div class="history-title">Trilogika Edutama</div>
                    <p>
                        Lembaga Pendidikan Vokasi dan Pelatihan Ketenagakerjaan yang
                        berkembang dari Yayasan Bhakti Bangsa.
                    </p>
                    <img src="{{ asset('image/history/trilogika.JPG') }}">
                </div>
            </div>

            <!-- 2022 -->
            <div class="col-lg-6" data-aos="fade-up">
                <div class="history-card">
                    <div class="history-year">2022</div>
                    <div class="history-title">LSP Pariwisata Indo Nusa</div>
                    <p>
                        Lembaga sertifikasi profesi sektor pariwisata untuk meningkatkan
                        daya saing tenaga kerja.
                    </p>
                    <img src="{{ asset('image/history/lsppin.JPG') }}">
                </div>
            </div>

            <!-- 2024 -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="history-card">
                    <div class="history-year">2024</div>
                    <div class="history-title">Trilogika Beauty Academy</div>
                    <p>
                        Lembaga pelatihan yang berfokus pada peningkatan keterampilan
                        masyarakat Indonesia.
                    </p>
                    <img src="{{ asset('image/history/tebeauty.jpg') }}">
                </div>
            </div>

        </div>
    </div>

</section>


</main>

@endsection
