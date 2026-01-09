<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('image/logoadmin.png') }}" alt="Logo" style="height: 60px;" srcset=""></a>
                </div>
                <div class="theme-toggle d-flex gap-2  align-items-center mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        aria-hidden="true" role="img" class="iconify iconify--system-uicons" width="20"
                        height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21">
                        <g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                opacity=".3"></path>
                            <g transform="translate(-210 -1)">
                                <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                <circle cx="220.5" cy="11.5" r="4"></circle>
                                <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                            </g>
                        </g>
                    </svg>
                    <div class="form-check form-switch fs-6">
                        <input class="form-check-input  me-0" type="checkbox" id="toggle-dark">
                        <label class="form-check-label"></label>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                        aria-hidden="true" role="img" class="iconify iconify--mdi" width="20" height="20"
                        preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                        </path>
                    </svg>
                </div>
                <div class="sidebar-toggler  x">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                @role('guest')
                    <li class="sidebar-title">Menu</li>
                    <li class="sidebar-item">
                        <a href="{{ route('apl-01.index') }}" class='sidebar-link'>
                            <i class="bi bi-grid-fill"></i>
                            <span>Form APL 01</span>
                            @if (session('check'))
                                <div class="badge bg-success ms-auto">
                                    <small class="bi bi-check"></small>
                                </div>
                            @endif
                        </a>
                    </li>


                @endrole
                @role('admin')
                    <li class="sidebar-title">Menu</li>
                    <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }} ">
                        <a href="{{ route('dashboard') }}" class='sidebar-link'>
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    {{-- <li class="sidebar-title">Pendaftaran</li>
                </li> --}}

                    <li class="sidebar-item {{ request()->is('admin/pesan-program*') ? 'active' : '' }} ">
                        <a href="{{ route('pesan-program.index') }}" class="sidebar-link">
                            <i class="bi bi-life-preserver"></i>
                            <span>Pendaftaran Langsung</span>
                        </a>
                    </li>

                    {{-- Pages Feature (submenu) - cek beberapa URI /admin/... --}}
                    @php
                        $pagesActive = request()->is('admin/card*') || request()->is('admin/program*') ||
                                    request()->is('admin/categories*') || request()->is('admin/article*') ||
                                    request()->is('admin/portofolio*') || request()->is('admin/partner*') ||
                                    request()->is('admin/testimonial*');
                    @endphp

                    <li class="sidebar-item  has-sub {{ $pagesActive ? 'active open' : '' }}">
                        <a href="#" class='sidebar-link {{ $pagesActive ? 'active' : '' }}'>
                            <i class="bi bi-gear"></i>
                            <span>Pages Feature</span>
                        </a>
                        <ul class="submenu" style="{{ $pagesActive ? 'display:block;' : '' }}">
                            <li class="submenu-item {{ request()->is('admin/card*') ? 'active' : '' }} ">
                                <a href="{{ route('card.index') }}">Cards</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/program*') ? 'active' : '' }} ">
                                <a href="{{ route('admin.program.index') }}">Programs</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/categories*') ? 'active' : '' }} ">
                                <a href="{{ route('admin.categories.index') }}">Kategori</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/article*') ? 'active' : '' }} ">
                                <a href="{{ route('article.index') }}">Article</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/portofolio*') ? 'active' : '' }} ">
                                <a href="{{ route('portofolio.index') }}">Portofolio</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/partner*') ? 'active' : '' }}">
                                <a href="{{ route('partner.index') }}">Partner</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/testimonial*') ? 'active' : '' }}">
                                <a href="{{ route('testimonial.index') }}">Testimonial</a>
                            </li>

                        </ul>
                    </li>
                    {{-- Form Fb Ads --}}
                    @php
                        $fbActive = request()->is('admin/fbAds*') || request()->is('admin/fbMessage*');
                    @endphp

                    <li class="sidebar-item  has-sub {{ $fbActive ? 'active open' : '' }}">
                        <a href="#" class='sidebar-link {{ $fbActive ? 'active' : '' }}'>
                            <i class="bi bi-facebook"></i>
                            <span>Form Fb Ads</span>
                        </a>
                        <ul class="submenu" style="{{ $fbActive ? 'display:block;' : '' }}">
                            <li class="submenu-item {{ request()->is('admin/fbAds*') ? 'active' : '' }}">
                                <a href="{{ route('fbAds.index') }}">Ads</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/fbMessage*') ? 'active' : '' }}">
                                <a href="{{ route('fbMessage.index') }}">Message</a>
                            </li>
                        </ul>
                    </li>
                    {{-- APL 01 Feature --}}
                    @php
                        $aplFeatureActive = request()->is('admin/schema*') || request()->is('admin/user*') || request()->is('admin/data-sertifikasi*');
                    @endphp

                    <li class="sidebar-item  has-sub {{ $aplFeatureActive ? 'active open' : '' }}">
                        <a href="#" class='sidebar-link {{ $aplFeatureActive ? 'active' : '' }}'>
                            <i class="bi bi-gear"></i>
                            <span>APL 01 Feature</span>
                        </a>
                        <ul class="submenu" style="{{ $aplFeatureActive ? 'display:block;' : '' }}">
                            <li class="submenu-item {{ request()->is('admin/schema*') ? 'active' : '' }}">
                                <a href="{{ route('schema.index') }}">Schema</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/user*') ? 'active' : '' }}">
                                <a href="{{ route('user.index') }}">Peserta</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/data-sertifikasi*') ? 'active' : '' }}">
                                <a href="{{ route('data-sertifikasi.index') }}">Sertifikasi</a>
                            </li>
                        </ul>
                    </li>
                    {{-- Manajemen Peserta (admin) --}}
                    <li class="sidebar-item {{ request()->is('admin/peserta*') ? 'active' : '' }}">
                        <a href="{{ route('peserta.index') }}" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Manajemen Peserta</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->is('admin/esertif*') ? 'active' : '' }}">
                        <a href="{{ route('esertif.index') }}" class='sidebar-link {{ request()->is('admin/esertif*') ? 'active' : '' }}'>
                            <i class="bi bi-award-fill"></i>
                            <span>E-Sertifikat</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ request()->is('admin/sertifikat-kompetensi*') ? 'active' : '' }}">
                        <a href="{{ route('sertifikat-kompetensi.index') }}" class='sidebar-link {{ request()->is('admin/sertifikat-kompetensi*') ? 'active' : '' }}'>
                            <i class="bi bi-patch-check-fill"></i>
                            <span>Sertifikat Kompetensi</span>
                        </a>
                    </li>
                @endrole
                @role('super-admin')
                    <li class="sidebar-title">Menu</li>
                    <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }} ">
                        <a href="{{ route('dashboard') }}" class='sidebar-link'>
                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->is('admin/pesan-program*') ? 'active' : '' }} ">
                        <a href="{{ route('pesan-program.index') }}" class="sidebar-link">
                            <i class="bi bi-life-preserver"></i>
                            <span>Pendaftaran Langsung</span>
                        </a>
                    </li>

                    {{-- Pages Feature (submenu) --}}
                    @php
                        $pagesActiveSuperadmin = request()->is('admin/card*') || request()->is('admin/program*') ||
                                    request()->is('admin/categories*') || request()->is('admin/article*') ||
                                    request()->is('admin/portofolio*') || request()->is('admin/partner*');
                    @endphp

                    <li class="sidebar-item  has-sub {{ $pagesActiveSuperadmin ? 'active open' : '' }}">
                        <a href="#" class='sidebar-link {{ $pagesActiveSuperadmin ? 'active' : '' }}'>
                            <i class="bi bi-gear"></i>
                            <span>Pages Feature</span>
                        </a>
                        <ul class="submenu" style="{{ $pagesActiveSuperadmin ? 'display:block;' : '' }}">
                            <li class="submenu-item {{ request()->is('admin/card*') ? 'active' : '' }} ">
                                <a href="{{ route('card.index') }}">Cards</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/program*') ? 'active' : '' }} ">
                                <a href="{{ route('admin.program.index') }}">Programs</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/categories*') ? 'active' : '' }} ">
                                <a href="{{ route('admin.categories.index') }}">Kategori</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/article*') ? 'active' : '' }} ">
                                <a href="{{ route('article.index') }}">Article</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/portofolio*') ? 'active' : '' }} ">
                                <a href="{{ route('portofolio.index') }}">Portofolio</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/partner*') ? 'active' : '' }}">
                                <a href="{{ route('partner.index') }}">Partner</a>
                            </li>
                        </ul>
                    </li>

                    {{-- Form Fb Ads --}}
                    @php
                        $fbActiveSuperadmin = request()->is('admin/fbAds*') || request()->is('admin/fbMessage*');
                    @endphp

                    <li class="sidebar-item  has-sub {{ $fbActiveSuperadmin ? 'active open' : '' }}">
                        <a href="#" class='sidebar-link {{ $fbActiveSuperadmin ? 'active' : '' }}'>
                            <i class="bi bi-facebook"></i>
                            <span>Form Fb Ads</span>
                        </a>
                        <ul class="submenu" style="{{ $fbActiveSuperadmin ? 'display:block;' : '' }}">
                            <li class="submenu-item {{ request()->is('admin/fbAds*') ? 'active' : '' }}">
                                <a href="{{ route('fbAds.index') }}">Ads</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/fbMessage*') ? 'active' : '' }}">
                                <a href="{{ route('fbMessage.index') }}">Message</a>
                            </li>
                        </ul>
                    </li>

                    {{-- APL 01 Feature --}}
                    @php
                        $aplFeatureActiveSuperadmin = request()->is('admin/schema*') || request()->is('admin/user*') || request()->is('admin/data-sertifikasi*');
                    @endphp

                    <li class="sidebar-item  has-sub {{ $aplFeatureActiveSuperadmin ? 'active open' : '' }}">
                        <a href="#" class='sidebar-link {{ $aplFeatureActiveSuperadmin ? 'active' : '' }}'>
                            <i class="bi bi-gear"></i>
                            <span>APL 01 Feature</span>
                        </a>
                        <ul class="submenu" style="{{ $aplFeatureActiveSuperadmin ? 'display:block;' : '' }}">
                            <li class="submenu-item {{ request()->is('admin/schema*') ? 'active' : '' }}">
                                <a href="{{ route('schema.index') }}">Schema</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/user*') ? 'active' : '' }}">
                                <a href="{{ route('user.index') }}">Peserta</a>
                            </li>
                            <li class="submenu-item {{ request()->is('admin/data-sertifikasi*') ? 'active' : '' }}">
                                <a href="{{ route('data-sertifikasi.index') }}">Sertifikasi</a>
                            </li>
                        </ul>
                    </li>

                    {{-- Manajemen Peserta --}}
                    <li class="sidebar-item {{ request()->is('admin/peserta*') ? 'active' : '' }}">
                        <a href="{{ route('peserta.index') }}" class='sidebar-link'>
                            <i class="bi bi-people-fill"></i>
                            <span>Manajemen Peserta</span>
                        </a>
                    </li>

                    {{-- E-Sertifikat --}}
                    <li class="sidebar-item {{ request()->is('admin/esertif*') ? 'active' : '' }}">
                        <a href="{{ route('esertif.index') }}" class='sidebar-link {{ request()->is('admin/esertif*') ? 'active' : '' }}'>
                            <i class="bi bi-award-fill"></i>
                            <span>E-Sertifikat</span>
                        </a>
                    </li>
                    <li class="sidebar-item {{ request()->is('admin/sertifikat-kompetensi*') ? 'active' : '' }}">
                        <a href="{{ route('sertifikat-kompetensi.index') }}" class='sidebar-link {{ request()->is('admin/sertifikat-kompetensi*') ? 'active' : '' }}'>
                            <i class="bi bi-patch-check-fill"></i>
                            <span>Sertifikat Kompetensi</span>
                        </a>
                    </li>
                @endrole
                <li class="sidebar-item  ">
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <a href="#" class='sidebar-link'
                            onclick="event.preventDefault();
                                this.closest('form').submit();"><i
                                class="bi bi-box-arrow-left"></i>
                            <span>Logout</span></a>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
