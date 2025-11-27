@extends('layouts.front.main')

@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title" data-aos="fade">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Cara Pendaftaran</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('page.home') }}">Home</a></li>
                        <li class="current">Cara Pendaftaran</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Registration Steps Section -->
        <section class="section">
            <div class="container">

                <!-- Hero Text -->
                <div class="row mb-5" data-aos="fade-up">
                    <div class="col-12 text-center">
                        <h2 class="mb-3">Bergabung dengan Trilogita Edutama sangat mudah!</h2>
                        <p class="text-muted">Ikuti langkah-langkah sederhana berikut untuk memulai perjalanan pembelajaran Anda bersama kami.</p>
                    </div>
                </div>

                <!-- Registration Steps -->
                <div class="row mb-5">
                    <div class="col-12">
                        <h3 class="mb-4">Langkah Pendaftaran</h3>
                    </div>
                </div>

                <!-- Step 1 -->
                <div class="row mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width: 60px; height: 60px; background-color: #4285F4;">
                                            <i class="bi bi-person-plus-fill text-white fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="mb-0">Langkah 1</h5>
                                            <span class="badge bg-primary">Buat Akun</span>
                                        </div>
                                        <p class="text-muted mb-0">Daftar dengan mengisi formulir pendaftaran. Anda hanya perlu email dan password untuk memulai.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="row mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width: 60px; height: 60px; background-color: #34A853;">
                                            <i class="bi bi-file-earmark-text-fill text-white fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="mb-0">Langkah 2</h5>
                                            <span class="badge bg-success">Pilih Program</span>
                                        </div>
                                        <p class="text-muted mb-0">Jelajahi berbagai program pelatihan kami dan pilih yang sesuai dengan kebutuhan Anda.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="row mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width: 60px; height: 60px; background-color: #FBBC04;">
                                            <i class="bi bi-credit-card-fill text-white fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="mb-0">Langkah 3</h5>
                                            <span class="badge bg-warning">Lakukan Pembayaran</span>
                                        </div>
                                        <p class="text-muted mb-0">Pilih metode pembayaran yang tersedia dan selesaikan transaksi dengan aman.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="row mb-5" data-aos="fade-up" data-aos-delay="400">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                                             style="width: 60px; height: 60px; background-color: #EA4335;">
                                            <i class="bi bi-check-circle-fill text-white fs-4"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h5 class="mb-0">Langkah 4</h5>
                                            <span class="badge bg-danger">Mulai Belajar</span>
                                        </div>
                                        <p class="text-muted mb-0">Setelah pembayaran dikonfirmasi, Anda dapat langsung mengakses materi pembelajaran.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Requirements Section -->
                <div class="row mb-5" data-aos="fade-up">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm bg-light">
                            <div class="card-body p-4">
                                <h4 class="mb-4">Persyaratan Pendaftaran</h4>
                                <p class="mb-3">Pastikan Anda memiliki dokumen dan informasi berikut sebelum mendaftar:</p>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                        Email aktif yang valid
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                        Nomor telepon/WhatsApp
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                        Identitas diri (KTP/Paspor)
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                                        Metode pembayaran (Transfer Bank, E-wallet, atau Kartu Kredit)
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA Button -->
                <div class="row mb-5" data-aos="fade-up">
                    <div class="col-12 text-center">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                        </a>
                    </div>
                </div>

                <!-- FAQ Section -->
                <div class="row" data-aos="fade-up">
                    <div class="col-12">
                        <h3 class="mb-4">Pertanyaan yang Sering Diajukan</h3>

                        <div class="accordion" id="faqAccordion">
                            <!-- FAQ 1 -->
                            <div class="accordion-item border-0 shadow-sm mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        <strong>Berapa lama proses pendaftaran?</strong>
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Proses pendaftaran hanya membutuhkan waktu 5-10 menit. Setelah pembayaran dikonfirmasi, Anda dapat langsung mengakses program.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 2 -->
                            <div class="accordion-item border-0 shadow-sm mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        <strong>Apakah saya bisa mendaftar lebih dari satu program?</strong>
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Ya, Anda dapat mendaftar untuk beberapa program sekaligus. Setiap program akan muncul di dashboard Anda.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ 3 -->
                            <div class="accordion-item border-0 shadow-sm mb-3">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        <strong>Bagaimana cara pembayaran?</strong>
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Kami menerima berbagai metode pembayaran termasuk transfer bank, e-wallet (GoPay, OVO, DANA), dan kartu kredit.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Support -->
                <div class="row mt-5" data-aos="fade-up">
                    <div class="col-12">
                        <div class="alert alert-info d-flex align-items-center" role="alert">
                            <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                            <div>
                                Masih ada pertanyaan? Hubungi tim support kami di
                                <a href="mailto:support@trilogitaedutama.com" class="alert-link">support@trilogitaedutama.com</a>
                                atau melalui WhatsApp di
                                <a href="https://wa.me/6281234567890" class="alert-link">+62 812-3456-789</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section><!-- End Registration Steps Section -->

    </main>
@endsection
