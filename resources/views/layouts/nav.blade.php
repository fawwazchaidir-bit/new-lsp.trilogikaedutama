<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trilogika Edutama</title>
    <style>
        /* Default text color (white) */
        .logo-text {
            color: white;
            /* Warna putih untuk tampilan awal */
            transition: color 0.3s ease;
            /* Smooth transition */
        }

        /* Text color on scroll (black) */
        .scrolled .logo-text {
            color: black;
            /* Warna hitam setelah digulir ke bawah */
        }

        @media only screen and (max-width: 600px) {
            .logo-text {
                color: black;
                /* Warna hitam untuk tampilan mobile */
            }

        }

        @media only screen and (max-width: 400px) {
            .logo-text {
                font-size: 11px;
                display: none;
                /* Warna hitam untuk tampilan mobile */
            }
        }
    </style>
</head>

<body>
    <nav class="main-nav">
        <!-- ***** Logo Start ***** -->
        <a href="{{ route('page.home') }}" class="logo" style="font-size: 16px;">
            <img src="{{asset('front/assets/images/lpk.svg')}}" alt="" style="width: 80px;">
            <span class="logo-text">Trilogika Edutama</span>
        </a>
        <!-- ***** Logo End ***** -->
        <!-- ***** Menu Start ***** -->
        <ul class="nav">
            <li class="{{request()->segment(1) ? '': 'scroll-to-section'}}"><a href="{{request()->segment(1) ? '/' : '#top'}}">Home</a></li>
            <li class="has-sub">
                <a href="javascript:void(0)">Pelatihan</a>
                <ul class="sub-menu" style="list-style: none; width:300px;">
                    @foreach ($courses as $course)
                    <li><a href="#">{{$course->title}}</a></li>
                    @endforeach
                </ul>
            </li>
            <li class="{{request()->segment(1) ? '': 'scroll-to-section'}}"><a href="{{request()->segment(1) ? '/' : '#meetings'}}">Jadwal</a></li>
            <li class="{{request()->segment(1) ? '': 'scroll-to-section'}}"><a href="{{request()->segment(1) ? '/' : '#article'}}">Artikel</a></li>
            {{--
            <li class="{{request()->segment(1) ? '': 'scroll-to-section'}}"><a href="{{request()->segment(1) ? '/' : '#courses'}}">Pelatihan</a></li>
            --}}
            <li class="{{request()->segment(1) ? '': ''}}"><a href="{{ route("page.contact") }}">Kontak</a></li>
        </ul>
        <a class="menu-trigger">
            <span>Menu</span>
        </a>
        <!-- ***** Menu End ***** -->
    </nav>

    <script>
        // Add scroll event listener
        window.addEventListener('scroll', function() {
            // Get the navigation bar
            var nav = document.querySelector('.main-nav');
            // Toggle the 'scrolled' class based on the scroll position
            if (window.scrollY > 0) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>

</html>
