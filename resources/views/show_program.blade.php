@extends('layouts.main')
@php
setlocale(LC_TIME, 'id_ID');
App::setLocale('id');
@endphp
@section('style')
<style>
    footer {
        background-image: url("{{asset('front/assets')}}/images/meetings-bg.jpg");
        background-position: center center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        background-size: cover;
    }

    section.heading-page {
        background-image: none;
        background-position: center center;
        background-repeat: no-repeat;
        background-size: cover;
        padding-top: 300px;
        padding-bottom: 110px;
        text-align: center;
        filter: grayscale(70%) brightness(50%);
    }

    .header-area {
        background-color: var(--bs-gray-dark);
        position: absolute;
        top: 40px;
        left: 0;
        right: 0;
        z-index: 100;
        -webkit-transition: all .5s ease 0s;
        -moz-transition: all .5s ease 0s;
        -o-transition: all .5s ease 0s;
        transition: all .5s ease 0s;
    }

    section.contact-us {
        background-image: none;
    }

    .meeting-single-item .down-content p.description {
        margin-top: 0px;
        padding-top: 0px;
        border-top: 1px solid #eee;
        margin-bottom: 0px;
        padding-bottom: 0px;
        border-bottom: 1px solid #eee;
    }

    .social {
        top: 5px;
        position: relative;
        margin: 0;
    }

    .list-unstyled {
        padding-left: 0;
        list-style: none;
    }

    /* recent article<1000px */
    @media (max-width: 1000px) {
        #recent-article {
            display: none;
        }
    }

    /* Style for consistent image sizes */
    .consistent-image {
        width: 100%; /* Ensures the image takes the full width of its container */
        height: 300px; /* Sets a fixed height */
        object-fit: cover; /* Ensures the image covers the container while maintaining aspect ratio */
    }
</style>
@endsection

@section('content')
<section class="heading-page header-text mb-30" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h6 class="pt-5"></h6>
                <h2 class="pt-5"></h2>
            </div>
        </div>
    </div>
</section>
<section class="bg-white" style="margin-top: -350px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mb-5">
                <div class="meeting-single-item">
                    @if (!$program->image)
                    <img src="{{asset('image/img_default.jpg')}}" class="consistent-image" alt="Default Image">
                    @else
                    <div class="d-flex justify-content-center">
                        <img src="{{asset('image/program/'.$program->image)}}" class="img-fluid consistent-image" alt="Program Image">
                    </div>
                    @endif
                    <div class="text-center">
                        <h4 class="fs-2" style="margin-top:90px;">{{$program->title}}</h4>
                        <p class="text-secondary">By: Admin | {{Carbon\Carbon::parse($program->update_at)->locale('id')->isoFormat('DD MMMM YYYY')}}</p>
                    </div>
                </div>
                <div class="col-lg-4 mt-5 mb-2 ms-4 float-md-end" id="recent-article">
                    <h4 class="d-flex justify-content-center mb-3">Program Lainya</h4>
                    <hr>
                    {{-- @foreach ($related as $relate) --}}
                    <div class="card mt-2" style="border: none;">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{asset('image/program/'.$program->image)}}" class="consistent-image" alt="Related Program Image">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    {{-- <a class="text-dark" href="{{route('article.slug',$relate->slug)}}"> --}}
                                    <h6 class="card-title">{{$program->title}}</h6>
                                    </a>
                                    <p class="card-text"></p>
                                    <p class="card-text"><small class="text-body-secondary">
                                            <i class="far fa-clock"></i> {{$program->created_at->diffForHumans()}}</small></p>
                                </div>
                            </div>
                        </div>
                        <hr>
                    </div>
                    {{-- @endforeach --}}
                </div>
                <p class="description mb-5">
                    {!!$program->content!!}
                </p>
                <div class="d-flex justify-content-center">
                    <a href="{{ route('pesan.program', $program->slug) }}" class="btn btn-primary"> Daftar Sekarang </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')

<script src="https://cdn.jsdelivr.net/npm/sharer.js@latest/sharer.min.js"></script>
<script>
    // popover
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
    $(document).ready(function() {
        $('[data-toggle="popover"]').popover();
    });

    function copyURL(icon) {
        var currentURL = window.location.href;

        var tempInput = document.createElement("input");
        tempInput.value = currentURL;
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);

        console.log("URL copied: " + currentURL)
        icon.classList.add('text-secondary');
    }
</script>
@endsection
