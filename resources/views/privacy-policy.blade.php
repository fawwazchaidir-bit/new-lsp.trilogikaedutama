@extends('layouts.main')
@php
setlocale(LC_TIME, 'id_ID');
App::setLocale('id');
@endphp
@section('style')
<style>

    html, body {
        overflow-x: hidden;
    }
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

    /* Buuton */
    .btn-daftar {
        color: white;
        border: none;
        background: rgb(60, 156, 246);
        padding: 15px;
        font-size: 14px;
        text-align: center;
        cursor: pointer;
        border-radius: 20px;

        box-shadow:
            0 0 20px #bdb;

    }


    .btn-daftar:hover {

        transform: scale(1.05);
        border: none;
        background: gray;
        padding: 15px;
        font-size: 14px;
        text-align: center;
        cursor: pointer;
        border-radius: 20px;


        background: linear-gradient(110deg, #ff2400, #e81d1d,
                #e8b71d, #e3e81d, #1de840, #2b1de8, #1ddde8, #dd00f3, #dd00f3);

        background-size: 1800% 1800%;

        -webkit-animation: rainbow 14s ease infinite;
        -z-animation: rainbow 14s ease infinite;
        -o-animation: rainbow 14s ease infinite;
        animation: rainbow 14s ease infinite;

    }


    @-webkit-keyframes rainbow {
        0% {
            background-position: 0% 82%
        }

        50% {
            background-position: 100% 19%
        }

        100% {
            background-position: 0% 82%
        }
    }

    @-moz-keyframes rainbow {
        0% {
            background-position: 0% 82%
        }

        50% {
            background-position: 100% 19%
        }

        100% {
            background-position: 0% 82%
        }
    }

    @-o-keyframes rainbow {
        0% {
            background-position: 0% 82%
        }

        50% {
            background-position: 100% 19%
        }

        100% {
            background-position: 0% 82%
        }
    }

    @keyframes rainbow {
        0% {
            background-position: 0% 82%
        }

        50% {
            background-position: 100% 19%
        }

        100% {
            background-position: 0% 82%
        }

    }

    /* Close Button */

    /* Style for consistent image sizes */
    .consistent-image {
        width: 100%;
        /* Ensures the image takes the full width of its container */
        height: 300px;
        /* Sets a fixed height */
        object-fit: cover;
        /* Ensures the image covers the container while maintaining aspect ratio */
    }

    .bg-1 {
        background: linear-gradient(to left, #000046, #1cb5e0);
        background-color: #ffffff;
        background-image: url("https://www.transparenttextures.com/patterns/brick-wall.png");
        /* This is mostly intended for prototyping; please download the pattern and re-host for production environments. Thank you! */
    }
</style>
@endsection
<div class="bg-1">
    @section('content')
    <section class="heading-page header-text mb-30" id="top">
        <div class="container-1">
            <div class="row">
                <div class="col-lg-12">
                    <h6 class="pt-5"></h6>
                    <h2 class="pt-5"></h2>
                </div>
            </div>
        </div>
</div>

</section>
<section class="bg-1" style="margin-top: -350px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mb-5">
                <h1 class="text-center">Privacy Policy</h1><br><br><br>
                <b>Kebijakan Privasi</b>
                <p>Trilogika Edutama berkomitmen untuk melindungi privasi data pribadi Anda. Kebijakan privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, mengungkapkan, dan melindungi informasi pribadi Anda ketika Anda melakukan pembayaran untuk pelatihan yang kami tawarkan.
                </p>
                <b>Informasi Yang Kami Kumpulkan</b>
                <ul>
                    <li>Informasi Pribadi: Nama lengkap, alamat email, nomor telepon, alamat pengiriman, dan informasi pembayaran (seperti nomor kartu kredit atau rekening bank).
                    </li>
                    <li>Informasi Transaksi: Detail transaksi pembayaran, termasuk tanggal, jumlah, dan metode pembayaran yang digunakan.
                    </li>
                    <li>Informasi Teknis: Alamat IP, jenis browser, dan sistem operasi yang Anda gunakan saat mengakses layanan kami.
                    </li>
                </ul><br>

                <b>Penggunaan Informasi</b>
                <p>Kami menggunakan informasi pribadi Anda untuk:</p>
                <ul>
                    <li>Memroses pembayaran: Kami menggunakan informasi pembayaran Anda untuk memproses pembayaran pelatihan yang Anda daftarkan.
                    </li>
                    <li>Mengkonfirmasi pendaftaran: Kami menggunakan informasi kontak Anda untuk mengirimkan konfirmasi pendaftaran dan detail pelatihan.
                    </li>
                    <li>Memberikan dukungan pelanggan: Kami menggunakan informasi Anda untuk memberikan dukungan pelanggan dan menjawab pertanyaan Anda.
                    </li>
                    <li>Memberikan dukungan pelanggan: Kami menggunakan informasi Anda untuk memberikan dukungan pelanggan dan menjawab pertanyaan Anda.
                    </li>
                    <li>Mengirimkan pembaruan: Kami mungkin menggunakan alamat email Anda untuk mengirimkan pembaruan terkait pelatihan, seperti pengingat jadwal, materi tambahan, atau informasi penting lainnya.
                    </li>
                    <li>Menganalisis data: Kami menganalisis data secara agregat untuk meningkatkan kualitas layanan kami dan mengembangkan produk baru.
                    </li><br>
                </ul>
                <b>Pengungkapan Informasi</b>
                <p>Kami dapat mengungkapkan informasi pribadi Anda kepada pihak ketiga yang terpercaya dalam hal berikut:
                </p>
                <ul>
                    <li>Penyedia pembayaran: Kami bekerja sama dengan penyedia pembayaran pihak ketiga untuk memproses pembayaran Anda. Kami hanya memberikan informasi yang diperlukan untuk menyelesaikan transaksi.
                    </li>
                    <li>Penasihat hukum: Kami dapat mengungkapkan informasi Anda kepada penasihat hukum kami jika diperlukan untuk melindungi hak dan kepentingan kami.
                    </li>
                    <li>Pihak berwenang: Kami dapat mengungkapkan informasi Anda jika diwajibkan oleh hukum atau untuk memenuhi permintaan dari pihak berwenang.
                    </li>
                </ul><br>

                <b>Keamanan Informasi</b>
                <p>Kami menerapkan langkah-langkah keamanan yang wajar untuk melindungi informasi pribadi Anda dari akses, penggunaan, pengungkapan, perubahan, atau penghancuran yang tidak sah. Namun, tidak ada metode transmisi data melalui internet atau penyimpanan data elektronik yang sepenuhnya aman.</p>

                <b>Hak Anda</b>
                <p>Anda memiliki hak untuk:</p>
                <ul>
                    <li>Mengakses: Anda dapat meminta salinan informasi pribadi yang kami simpan tentang Anda.
                    </li>
                    <li>Mengubah: Anda dapat meminta kami untuk memperbarui atau memperbaiki informasi pribadi Anda yang tidak akurat.
                    </li>
                    <li>Menghapus: Anda dapat meminta kami untuk menghapus informasi pribadi Anda dari catatan kami, dalam beberapa kondisi tertentu.
                    </li>
                </ul><br>
                <b>Perubahan Kebijakan Privasi</b>
                <p>Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Perubahan yang signifikan akan diumumkan melalui situs web kami.
                    Hubungi Kami
                    Jika Anda memiliki pertanyaan atau kekhawatiran tentang kebijakan privasi ini, silakan hubungi kami di: info@trilogikaedutama.id atau hubungi nomor 0857-0124-6319</p>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/sharer.js@latest/sharer.min.js"></script>
<script>
    function buttonAlert() {
        Swal.fire({
            title: 'Maaf',
            text: 'Pendaftaran program ini sudah ditutup!',
            icon: 'warning',
            confirmButtonText: 'Back',
            buttonSytling: false,
        })

    }
    // $('#sweetAlert').on('click', function() {
    // })


    // popover
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
    const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))
    $(document).ready(function() {
        $('[data-toggle="popover"]').popover();
    });
</script>
@endsection
