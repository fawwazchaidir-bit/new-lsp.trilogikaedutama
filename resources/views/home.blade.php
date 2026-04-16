@extends('layouts.main')

@section('style')
    <style>
        html,
        body {
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        .header-area {
            display: none !important;
        }

        /* Hide sub-header if we want a truly full hero, or just override its space */
        .sub-header {
            display: none !important;
        }


        /* Hide footer and WhatsApp widget to make it a full landing page block */
        footer,
        #WhatsApp {
            display: none !important;
        }


        .header-area {
            background-color: transparent !important;
            position: absolute !important;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
        }

        .hero-section {
            position: relative;
            height: 100vh;
            width: 100vw;
            background-image: url('{{ asset('image/lsp-hero.jpeg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.7));
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            padding: 0 20px;
            max-width: 800px;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 25px;
            line-height: 1.2;
            text-transform: capitalize;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 40px;
            color: #f1f1f1;
            font-weight: 300;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 14px 36px;
            font-size: 1.1rem;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-login {
            background-color: #a12c2f;
            color: white;
            border: 2px solid #a12c2f;
            box-shadow: 0 4px 15px rgba(161, 44, 47, 0.4);
        }

        .btn-login:hover {
            background-color: transparent;
            color: white;
            border-color: white;
            transform: translateY(-2px);
        }

        .btn-register {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-register:hover {
            background-color: white;
            color: #a12c2f;
            transform: translateY(-2px);
        }

        /* Media queries for responsiveness */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }

            .cta-buttons {
                flex-direction: column;
                gap: 15px;
            }

            .btn-hero {
                width: 100%;
            }

            .hero-logo {
                top: 20px;
                left: 20px;
                width: 90px;
            }
        }

        .hero-logo {
            position: absolute;
            top: 50px;
            left: 50px;
            z-index: 10;
            /* width: 120px; */
            /* height: auto; */
            height: 3rem;
            width: auto;
            filter: brightness(0) invert(1);
        }
    </style>
@endsection

@section('content')
    <section class="hero-section">
        <img src="{{ asset('image/logoplustext.png') }}" alt="Logo LPK TE" class="hero-logo">

        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>Manajemen Sertifikasi</h1>
            <p>Sistem Informasi dan Manajemen Ujian Sertifikasi Kompetensi Online. Buktikan kompetensi Anda sekarang.</p>
            @if (Auth::user())
                <div class="cta-buttons">
                    <a href="{{ route('dashboard') }}" class="btn-hero btn-login">Dashboard</a>
                </div>
            @else
                <div class="cta-buttons">
                    <a href="{{ route('login') }}" class="btn-hero btn-login">Login</a>
                    <a href="{{ route('register') }}" class="btn-hero btn-register">Register</a>
                </div>
            @endif
        </div>
    </section>
@endsection
