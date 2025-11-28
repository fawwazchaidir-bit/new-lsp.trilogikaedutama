<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="index.html" class="logo d-flex align-items-center me-auto">
            <img src="{{ asset('newfront') }}/assets/img/logo.png" alt="">
            <h1 class="sitename">Trilogika Edutama</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('page.home') }}" class="">Beranda</a></li>
                <li class="dropdown"><a href="#features"><span>Profil</span>
                        <i class="bi bi-chevron-down toggle-dropdown"> </i></a>
                    <ul>
                        <li><a href="#">Stuktur Organisasi</a></li>
                        <li><a href="{{ route('page.profil-pimpinan') }}">Profil Pimpinan</a></li>
                        <li><a href="{{ route('page.visi-misi') }}">Visi dan Misi</a></li>
                        <li><a href="{{ route('page.history') }}">Sejarah Singkat</a></li>
                    </ul>
                </li>
                <li class="dropdown"><a href="#features"><span>Program</span>
                        <i class="bi bi-chevron-down toggle-dropdown"> </i></a>
                    <ul>
                        <li><a href="{{ route('page.category.program', 'pelatihan_berbasis_kompetensi') }}">Pelatihan
                                berbasis kompetensi</a></li>
                        <li><a href="{{ route('page.category.program', 'webinar') }}">Webinar</a></li>
                        <li><a href="{{ route('page.category.program', 'kelas_internasional') }}">Kelas
                                Internasional</a>
                        </li>
                        <li><a href="{{ route('page.category.program', 'kelas_reguler') }}">Kelas Reguler</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('page.gallery') }}">Galeri</a></li>
                <li><a href="{{ route('page.articles') }}">Artikel</a></li>
                <li><a href="{{ route('page.contact') }}">Kontak</a></li>

                <li class="dropdown"><a href="#features"><span>Bantuan</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        <li><a href="{{ route('page.privacy_policy') }}">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('page.how.to.register') }}">Cara Daftar</a></li>
                        <li><a href="{{ route('page.how.to.pay') }}">Cara Bayar</a></li>
                        <!-- <li><a href="#">Bantuan 3</a></li> -->
                    </ul>
                </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <!-- <a class="btn-getstarted" href="index.html#about">Get Started</a> -->

    </div>
</header>
