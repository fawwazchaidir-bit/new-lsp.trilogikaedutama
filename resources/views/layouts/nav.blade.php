<nav class="main-nav">
    <!-- ***** Logo Start ***** -->
    <a href="{{ route('page.home') }}" class="logo" style=" font-size: 16px;">
        <img src="{{asset('front/assets/images/lpk.svg')}}" alt="" style="width: 80px; ">
        Trilogika Edutama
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
                <!-- <li><a href="#">Pelatihan Berbasis Kompetensi</a></li>
                <li><a href="#">Pelatihan ISO</a></li>
                <li><a href="#">Outing & Soft Skill</a></li>
                <li><a href="#">Bimbel CPNS, TNI & POLRI</a></li> -->
            </ul>
        </li>
        <li class="{{request()->segment(1) ? '': 'scroll-to-section'}}"><a href="{{request()->segment(1) ? '/' : '#meetings'}}">Jadwal</a></li>
        <li class="{{request()->segment(1) ? '': 'scroll-to-section'}}"><a href="{{request()->segment(1) ? '/' : '#article'}}">Artikel</a></li>
        {{--
            <li class="{{request()->segment(1) ? '': 'scroll-to-section'}}"><a href="{{request()->segment(1) ? '/' : '#courses'}}">Pelatihan</a></li>
        --}}
        <li class="{{request()->segment(1) ? '': ''}}"><a href="{{ route("page.contact") }}">Kontak</a></li>
    </ul>
    <a class='menu-trigger'>
        <span>Menu</span>
    </a>
    <!-- ***** Menu End ***** -->
</nav>
